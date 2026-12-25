# Testes de Unidade e Funcionais

A teoria está em [Testes de Software](../../../ConceitosAvancados/testes_software.md), aqui é ela dentro do Symfony, com PHPUnit

---

## Qual classe usar

| Quero testar                     | Estende          | Sobe o Symfony? | Velocidade |
|----------------------------------|------------------|-----------------|------------|
| uma classe sozinha               | `TestCase`       | não             | muito rápida |
| um serviço com o container       | `KernelTestCase` | sim             | média      |
| uma página, da URL ao HTML       | `WebTestCase`    | sim             | mais lenta |

Muitos testes de unidade, e funcionais nos caminhos que importam

---

## Unidade

```php
public function testNumeroEhPadronizado(): void
{
    $voo = new Voo();
    $voo->numero = ' vt101 ';

    self::assertSame('VT101', $voo->numero);
}
```

Todo teste tem três partes: **prepara**, **executa** e **confere**

### Vários casos, um teste

```php
#[DataProvider('situacoes')]
public function testSituacaoEncerrada(SituacaoVoo $situacao, bool $encerrado): void
{
    self::assertSame($encerrado, $situacao->encerrado());
}

public static function situacoes(): iterable
{
    yield 'previsto' => [SituacaoVoo::Previsto, false];
    yield 'decolou' => [SituacaoVoo::Decolou, true];
}
```

---

## Funcional

Um navegador de mentira, sem abrir janela:

```php
public function testUsuarioComumNaoCadastra(): void
{
    $this->navegador->loginUser($this->criarUsuario('ana@example.com'));

    $this->navegador->request('GET', '/voos/novo');

    self::assertResponseStatusCodeSame(403);
}
```

| Método                         | Faz                                       |
|--------------------------------|-------------------------------------------|
| `request('GET', '/')`          | visita a página                           |
| `submitForm('Salvar', [...])`  | preenche e envia pelo texto do botão      |
| `clickLink('Sair')`            | clica no link                             |
| `followRedirect()`             | segue o redirecionamento                  |
| `loginUser($usuario)`          | entra sem passar pela tela de login       |

---

## Banco nos testes

- Um banco **separado**, nunca o de desenvolvimento
- Cada teste começa com ele vazio e cria só o que precisa, assim a ordem não importa
- Aqui é um SQLite recriado no `setUp`, em [BancoTestCase](../projetos/airport/tests/Functional/BancoTestCase.php)

---

## O que vale testar

- O que **não pode** acontecer: visitante cadastrando, voo encerrado sendo alterado, formulário sem token
- A regra de negócio, e não se o framework funciona
- Bug corrigido ganha um teste, para não voltar

---

## Rodando

```bash
php vendor/bin/phpunit                                     # tudo
php vendor/bin/phpunit --testsuite=Unit                    # só os rápidos
php vendor/bin/phpunit --filter testAdminCadastra          # só um
```

---
