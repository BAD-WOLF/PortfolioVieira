# Mapeamento no Doctrine

Mapear é dizer como cada propriedade vira coluna, e isso é feito com **atributos** do PHP em cima da própria classe

---

## Uma entidade

```php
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
```

O `public private(set)` é a **visibilidade assimétrica** do PHP 8.4: todo mundo lê, só a classe altera, e sem precisar de `getNome()`

O `id` começa `null` porque quem gera é o banco, ele só existe depois do `flush`

---

## Do PHP para o banco

| PHP                  | Doctrine               | MySQL           |
|----------------------|------------------------|-----------------|
| `string`             | `string` (`length: n`) | `VARCHAR(n)`    |
| `string` longa       | `text`                 | `LONGTEXT`      |
| `int`                | `integer`              | `INT`           |
| `bool`               | `boolean`              | `TINYINT(1)`    |
| `string` (dinheiro)  | `decimal`              | `DECIMAL(p, s)` |
| `DateTimeImmutable`  | `datetime_immutable`   | `DATETIME`      |
| `enum` com valor     | `enumType: X::class`   | `VARCHAR`       |
| `array`              | `json`                 | `JSON`          |

- `?string` no PHP não torna a coluna nula sozinho, é preciso `nullable: true`
- O `decimal` chega como **string** de propósito, para não perder centavo na conversão para `float`

---

## Relacionamentos

| Tipo         | Exemplo                          | Onde fica a chave               |
|--------------|----------------------------------|---------------------------------|
| `ManyToOne`  | vários voos, uma companhia       | na tabela de `Voo`              |
| `OneToMany`  | o mesmo, visto pela companhia    | em lugar nenhum, é só o espelho |
| `ManyToMany` | voos e etiquetas                 | em uma tabela do meio, automática|
| `OneToOne`   | passageiro e passaporte          | no lado dono                    |

### Lado dono e lado inverso

É o que mais confunde, então a regra é uma só: **o lado dono é o que tem a coluna**, e só ele é olhado na hora de salvar

```php
class Voo // lado dono: inversedBy
{
    #[ORM\ManyToOne(inversedBy: 'voos')]
    #[ORM\JoinColumn(nullable: false)]
    public private(set) Companhia $companhia;
}

class Companhia // lado inverso: mappedBy
{
    #[ORM\OneToMany(targetEntity: Voo::class, mappedBy: 'companhia')]
    public private(set) Collection $voos;
}
```

Adicionar em `$companhia->voos` sem preencher `$voo->companhia` **não salva** o relacionamento

### ManyToMany com dados próprios

Passageiro e voo seria um `ManyToMany`, mas existe o **assento**, que não é de nenhum dos dois  
Quando a ligação tem dado próprio ela vira uma entidade (`Reserva`) com dois `ManyToOne`

---

## Cascade e orphanRemoval

| Opção                       | Efeito                                                       |
|-----------------------------|--------------------------------------------------------------|
| `cascade: ['persist']`      | salvar o voo salva também as reservas novas                  |
| `cascade: ['remove']`       | apagar o voo apaga as reservas, uma por uma, pelo PHP        |
| `orphanRemoval: true`       | tirou da coleção, é apagada do banco                         |
| `JoinColumn(onDelete: 'CASCADE')` | quem apaga é o **banco**, mais rápido                  |

`cascade` serve para quando o filho **não existe sem o pai**, em outro caso ele salva e apaga coisa que ninguém pediu

---

## Migrations

O banco também precisa de histórico, igual ao código:

```bash
php bin/console doctrine:migrations:diff      # compara as entidades com o banco e gera
php bin/console doctrine:migrations:migrate   # aplica as que faltam
php bin/console doctrine:schema:validate      # confere se o mapeamento e o banco batem
```

- Ler o arquivo gerado antes de aplicar, renomear coluna costuma sair como apagar e criar outra
- Migration publicada não se edita, se cria outra
- `doctrine:schema:update --force` em produção não, porque não deixa histórico

---

## Na prática

[entidade_relacionamento.php](exemplos/entidade_relacionamento.php) junta tudo isso e roda sem servidor de banco:

```bash
cd BancoDados/Doctrine/exemplos
composer install
php entidade_relacionamento.php
```

E dentro do Symfony, com migrations de verdade, está no [Airport em Symfony](../../PHP/Symfony/projetos/airport)

---
