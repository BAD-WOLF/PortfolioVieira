<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\Voo;
use App\Enum\SituacaoVoo;

final class VooTest extends BancoTestCase
{
    public function testListaEBusca(): void
    {
        $this->criarVoo('VT101', 'Salvador');
        $this->criarVoo('VT202', 'Recife');

        $this->navegador->request('GET', '/');
        self::assertResponseIsSuccessful();
        self::assertSelectorCount(2, 'tbody tr');

        $this->navegador->request('GET', '/?busca=recife');
        self::assertSelectorCount(1, 'tbody tr');
        self::assertSelectorTextContains('tbody', 'VT202');
    }

    public function testPorcentagemNaBuscaNaoViraCoringa(): void
    {
        $this->criarVoo();

        $this->navegador->request('GET', '/?busca=%25');

        self::assertSelectorTextContains('tbody', 'Nenhum voo encontrado');
    }

    public function testListaEhPaginada(): void
    {
        for ($i = 0; $i < 11; ++$i) {
            $this->criarVoo('VT' . (100 + $i));
        }

        $this->navegador->request('GET', '/?pagina=2');

        self::assertSelectorCount(1, 'tbody tr');
        self::assertSelectorTextContains('[aria-current]', '2');
    }

    public function testVooInexistenteResponde404(): void
    {
        $this->navegador->request('GET', '/voos/999');

        self::assertResponseStatusCodeSame(404);
    }

    public function testVisitanteVaiParaOLogin(): void
    {
        $this->navegador->request('GET', '/voos/novo');

        self::assertResponseRedirects('/login');
    }

    public function testUsuarioComumNaoCadastra(): void
    {
        $this->navegador->loginUser($this->criarUsuario('ana@example.com'));

        $this->navegador->request('GET', '/voos/novo');

        self::assertResponseStatusCodeSame(403);
    }

    public function testAdminCadastra(): void
    {
        $this->navegador->loginUser($this->criarUsuario('admin@example.com', admin: true));

        $this->navegador->request('GET', '/voos/novo');
        $this->navegador->submitForm('Salvar', [
            'voo[numero]' => 'vt303',
            'voo[origem]' => 'Salvador',
            'voo[destino]' => 'Natal',
            'voo[partida]' => '2030-02-01T10:30',
            'voo[situacao]' => 'previsto',
        ]);
        self::assertResponseStatusCodeSame(303);
        $this->navegador->followRedirect();

        self::assertSelectorTextContains('h1', 'VT303');
        self::assertSelectorTextContains('.aviso', 'Voo cadastrado.');
    }

    public function testFormularioInvalidoNaoSalva(): void
    {
        $this->navegador->loginUser($this->criarUsuario('admin@example.com', admin: true));

        $this->navegador->request('GET', '/voos/novo');
        $this->navegador->submitForm('Salvar', [
            'voo[numero]' => '123',
            'voo[origem]' => 'Natal',
            'voo[destino]' => 'Natal',
            'voo[partida]' => '',
        ]);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorCount(3, '.erro');
        self::assertSame(0, $this->em()->getRepository(Voo::class)->count());
    }

    public function testNaoRepeteVooNoMesmoHorario(): void
    {
        $this->criarVoo('VT101');
        $this->navegador->loginUser($this->criarUsuario('admin@example.com', admin: true));

        $this->navegador->request('GET', '/voos/novo');
        $this->navegador->submitForm('Salvar', [
            'voo[numero]' => 'VT101',
            'voo[origem]' => 'Natal',
            'voo[destino]' => 'Recife',
            'voo[partida]' => '2030-01-10T08:00',
        ]);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('.erro', 'Já existe um voo');
    }

    public function testAdminEditaEApaga(): void
    {
        $id = $this->criarVoo();
        $this->navegador->loginUser($this->criarUsuario('admin@example.com', admin: true));

        $this->navegador->request('GET', "/voos/{$id}/editar");
        $this->navegador->submitForm('Salvar', ['voo[destino]' => 'Maceió']);
        $this->navegador->followRedirect();
        self::assertSelectorTextContains('dl', 'Maceió');

        $this->navegador->submitForm('Apagar');
        self::assertResponseRedirects('/');
        self::assertSame(0, $this->em()->getRepository(Voo::class)->count());
    }

    public function testVooQueDecolouNaoPodeSerAlteradoNemPeloAdmin(): void
    {
        $id = $this->criarVoo(situacao: SituacaoVoo::Decolou);
        $this->navegador->loginUser($this->criarUsuario('admin@example.com', admin: true));

        $this->navegador->request('GET', "/voos/{$id}");
        self::assertSelectorNotExists('.perigo');

        $this->navegador->request('GET', "/voos/{$id}/editar");
        self::assertResponseStatusCodeSame(403);
    }

    public function testApagarSemTokenEhRecusado(): void
    {
        $id = $this->criarVoo();
        $this->navegador->loginUser($this->criarUsuario('admin@example.com', admin: true));

        $this->navegador->request('POST', "/voos/{$id}/apagar");

        self::assertSame(1, $this->em()->getRepository(Voo::class)->count());
    }

    public function testApi(): void
    {
        $this->criarVoo();

        $this->navegador->request('GET', '/api/voos');

        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame('Content-Type', 'application/json');
        $dados = json_decode($this->navegador->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
        self::assertSame(1, $dados['total']);
        self::assertSame('VT101', $dados['voos'][0]['numero']);
        self::assertSame('previsto', $dados['voos'][0]['situacao']);
    }
}
