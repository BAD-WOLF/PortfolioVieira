<?php

declare(strict_types=1);

// Exemplo prático de entidades e relacionamentos com Doctrine em PHP8.4
//
// É o mesmo banco do aeroporto de ../../MySQL, agora visto como objetos.
// Usa SQLite em memória, então não precisa de servidor:
//   composer install
//   php entidade_relacionamento.php

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\ORMSetup;
use Doctrine\ORM\Tools\SchemaTool;

require_once __DIR__ . '/vendor/autoload.php';

// 1:N - uma companhia opera vários voos
#[ORM\Entity]
class Companhia
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public private(set) ?int $id = null;

    // Lado inverso: não tem coluna, só aponta quem cuida do relacionamento
    /** @var Collection<int, Voo> */
    #[ORM\OneToMany(targetEntity: Voo::class, mappedBy: 'companhia')]
    public private(set) Collection $voos;

    public function __construct(
        #[ORM\Column(length: 80, unique: true)]
        public private(set) string $nome,
    ) {
        $this->voos = new ArrayCollection();
    }
}

#[ORM\Entity]
class Voo
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public private(set) ?int $id = null;

    /** @var Collection<int, Reserva> */
    #[ORM\OneToMany(targetEntity: Reserva::class, mappedBy: 'voo', cascade: ['persist'], orphanRemoval: true)]
    public private(set) Collection $reservas;

    public function __construct(
        #[ORM\Column(length: 10)]
        public private(set) string $numero,

        #[ORM\Column(length: 80)]
        public private(set) string $destino,

        #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
        public private(set) DateTimeImmutable $partida,

        // Lado dono: é aqui que fica a coluna companhia_id
        #[ORM\ManyToOne(inversedBy: 'voos')]
        #[ORM\JoinColumn(nullable: false)]
        public private(set) Companhia $companhia,
    ) {
        $this->reservas = new ArrayCollection();
        // Mantém os dois lados iguais na memória, o Doctrine não faz isso sozinho
        $companhia->voos->add($this);
    }

    // A regra fica na entidade, quem usa não monta a Reserva na mão
    public function reservar(Passageiro $passageiro, string $assento): Reserva
    {
        $reserva = new Reserva($this, $passageiro, $assento);
        $this->reservas->add($reserva);

        return $reserva;
    }
}

#[ORM\Entity]
class Passageiro
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public private(set) ?int $id = null;

    public function __construct(
        #[ORM\Column(length: 120)]
        public private(set) string $nome,

        #[ORM\Column(length: 180, unique: true)]
        public private(set) string $email,
    ) {}
}

// N:N com dados próprios (o assento) vira uma entidade no meio, e não um ManyToMany
#[ORM\Entity]
#[ORM\UniqueConstraint(columns: ['voo_id', 'assento'])]
class Reserva
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public private(set) ?int $id = null;

    public function __construct(
        #[ORM\ManyToOne(inversedBy: 'reservas')]
        #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
        public private(set) Voo $voo,

        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false)]
        public private(set) Passageiro $passageiro,

        #[ORM\Column(length: 4)]
        public private(set) string $assento,
    ) {}
}

// Configurando o EntityManager
$config = ORMSetup::createAttributeMetadataConfig([__DIR__], isDevMode: true);
$config->enableNativeLazyObjects(true); // Objetos lazy nativos do PHP 8.4, sem gerar classes de proxy
$conexao = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true], $config);
$em = new EntityManager($conexao, $config);

// Criando as tabelas a partir das entidades (em projeto de verdade quem faz isso são as migrations)
$entidades = array_map($em->getClassMetadata(...), [Companhia::class, Voo::class, Passageiro::class, Reserva::class]);
new SchemaTool($em)->createSchema($entidades);

// Gravando: o persist só avisa que o objeto existe, quem vai ao banco é o flush
$companhia = new Companhia('Vieira Air');
$salvador = new Voo('VT101', 'Salvador', new DateTimeImmutable('2030-01-10 08:00'), $companhia);
$rio = new Voo('VT202', 'Rio de Janeiro', new DateTimeImmutable('2030-01-10 14:30'), $companhia);
$ana = new Passageiro('Ana Souza', 'ana@example.com');
$bruno = new Passageiro('Bruno Lima', 'bruno@example.com');

$salvador->reservar($ana, '1A');
$salvador->reservar($bruno, '1B');
$rio->reservar($ana, '2C');

foreach ([$companhia, $salvador, $rio, $ana, $bruno] as $entidade) {
    $em->persist($entidade);
}
$em->flush();
echo "Companhia gravada com o id {$companhia->id}" . PHP_EOL;

// Limpa a memória, para as próximas buscas virem mesmo do banco
$em->clear();

// Navegando pelos objetos, sem escrever SQL
$companhia = $em->getRepository(Companhia::class)->findOneBy(['nome' => 'Vieira Air']);
echo PHP_EOL . "Voos da {$companhia->nome}:" . PHP_EOL;
foreach ($companhia->voos as $voo) {
    echo "- {$voo->numero} para {$voo->destino}, {$voo->reservas->count()} reserva(s)" . PHP_EOL;
}

// DQL: parece SQL, mas fala de classes e propriedades
// O JOIN com SELECT dos dois traz tudo em uma consulta só e evita o N+1
$em->clear();
$reservas = $em->createQuery(
    'SELECT r, v, p FROM Reserva r JOIN r.voo v JOIN r.passageiro p WHERE p.email = :email ORDER BY v.partida'
)->setParameter('email', 'ana@example.com')->getResult();

echo PHP_EOL . 'Reservas da Ana:' . PHP_EOL;
foreach ($reservas as $reserva) {
    echo "- {$reserva->voo->numero}, assento {$reserva->assento}" . PHP_EOL;
}

// orphanRemoval: tirou da coleção, saiu do banco
$voo = $em->getRepository(Voo::class)->findOneBy(['numero' => 'VT202']);
$voo->reservas->clear();
$em->flush();
echo PHP_EOL . 'Reservas depois do cancelamento: ' . $em->getRepository(Reserva::class)->count() . PHP_EOL;

// O banco recusa vender o mesmo assento duas vezes
$voo = $em->getRepository(Voo::class)->findOneBy(['numero' => 'VT101']);
$ana = $em->getRepository(Passageiro::class)->findOneBy(['email' => 'ana@example.com']);
$voo->reservar($ana, '1B');
try {
    $em->flush();
} catch (UniqueConstraintViolationException) {
    // Depois de um erro no flush o EntityManager fecha, e é preciso criar outro
    echo 'Assento 1B já está ocupado, EntityManager aberto? ' . ($em->isOpen() ? 'sim' : 'não') . PHP_EOL;
}
