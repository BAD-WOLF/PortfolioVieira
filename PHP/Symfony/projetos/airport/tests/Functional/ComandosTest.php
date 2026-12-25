<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\Usuario;
use App\Entity\Voo;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

final class ComandosTest extends BancoTestCase
{
    public function testCriaUsuarioComSenhaEmHash(): void
    {
        $comando = $this->comando('app:usuario:criar');
        $comando->setInputs(['curta', 'senha-bem-grande']); // a primeira é recusada e ele pergunta de novo
        $comando->execute(['email' => 'admin@example.com', '--admin' => true]);
        $comando->assertCommandIsSuccessful();

        $usuario = $this->em()->getRepository(Usuario::class)->findOneBy(['email' => 'admin@example.com']);
        self::assertContains('ROLE_ADMIN', $usuario->getRoles());
        self::assertTrue(password_verify('senha-bem-grande', $usuario->senha));
    }

    public function testNaoRepeteEmail(): void
    {
        $this->criarUsuario('ana@example.com');
        $comando = $this->comando('app:usuario:criar');

        self::assertSame(Command::FAILURE, $comando->execute(['email' => 'ana@example.com']));
    }

    public function testVoosDeExemploEntramUmaVezSo(): void
    {
        $comando = $this->comando('app:voos:exemplo');
        $comando->execute([]);
        $comando->execute([]);

        self::assertSame(5, $this->em()->getRepository(Voo::class)->count());
    }

    private function comando(string $nome): CommandTester
    {
        return new CommandTester(new Application(static::$kernel)->find($nome));
    }
}
