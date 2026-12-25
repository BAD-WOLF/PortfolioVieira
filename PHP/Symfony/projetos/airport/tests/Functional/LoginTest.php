<?php

declare(strict_types=1);

namespace App\Tests\Functional;

final class LoginTest extends BancoTestCase
{
    public function testEntraESai(): void
    {
        $this->criarUsuario('ana@example.com');

        $this->entrar('ana@example.com', self::SENHA);
        self::assertResponseRedirects('/');
        $this->navegador->followRedirect();
        self::assertSelectorTextContains('nav', 'ana@example.com');

        $this->navegador->clickLink('Sair');
        $this->navegador->followRedirect();
        self::assertSelectorTextContains('nav', 'Entrar');
    }

    public function testMesmaMensagemParaSenhaErradaEEmailInexistente(): void
    {
        $this->criarUsuario('ana@example.com');

        $this->entrar('ana@example.com', 'errada');
        $this->navegador->followRedirect();
        $senhaErrada = $this->navegador->getCrawler()->filter('.erro')->text();

        $this->entrar('ninguem@example.com', 'errada');
        $this->navegador->followRedirect();
        $emailInexistente = $this->navegador->getCrawler()->filter('.erro')->text();

        // Se fossem diferentes, a tela contaria para qualquer um quais e-mails existem
        self::assertSame($senhaErrada, $emailInexistente);
    }

    private function entrar(string $email, string $senha): void
    {
        $this->navegador->request('GET', '/login');
        $this->navegador->submitForm('Entrar', ['_username' => $email, '_password' => $senha]);
    }
}
