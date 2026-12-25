<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\Usuario;
use App\Entity\Voo;
use App\Enum\SituacaoVoo;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/** Cada teste começa com um navegador novo e o banco vazio. */
abstract class BancoTestCase extends WebTestCase
{
    protected const string SENHA = 'senha-de-teste';

    protected KernelBrowser $navegador;

    protected function setUp(): void
    {
        $this->navegador = static::createClient();

        $em = $this->em();
        $tabelas = $em->getMetadataFactory()->getAllMetadata();
        $schema = new SchemaTool($em);
        $schema->dropSchema($tabelas);
        $schema->createSchema($tabelas);
    }

    protected function em(): EntityManagerInterface
    {
        return static::getContainer()->get(EntityManagerInterface::class);
    }

    protected function criarVoo(
        string $numero = 'VT101',
        string $destino = 'Salvador',
        SituacaoVoo $situacao = SituacaoVoo::Previsto,
    ): int {
        $voo = new Voo();
        $voo->numero = $numero;
        $voo->origem = 'Guarulhos';
        $voo->destino = $destino;
        $voo->partida = new \DateTimeImmutable('2030-01-10 08:00');
        $voo->situacao = $situacao;
        $this->em()->persist($voo);
        $this->em()->flush();

        return $voo->id;
    }

    protected function criarUsuario(string $email, bool $admin = false): Usuario
    {
        $usuario = new Usuario($email, $admin ? ['ROLE_ADMIN'] : []);
        $usuario->senha = static::getContainer()->get(UserPasswordHasherInterface::class)->hashPassword($usuario, self::SENHA);
        $this->em()->persist($usuario);
        $this->em()->flush();

        return $usuario;
    }
}
