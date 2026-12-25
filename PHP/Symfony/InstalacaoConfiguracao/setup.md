# 🎼 Symfony: Instalação e Configuração

Symfony é um conjunto de **componentes PHP** e também o framework que junta todos eles  
Muita coisa que não é Symfony usa peças dele por baixo, o Laravel e o Composer são exemplos

---

## O que precisa ter

| Ferramenta  | Para quê                                          |
|-------------|---------------------------------------------------|
| PHP 8.4     | o Symfony 7.4 aceita a partir do 8.2, mas aqui eu uso Property Hooks |
| Composer    | instalar as dependências                          |
| Symfony CLI | opcional, traz servidor local e atalhos           |

Sobre a versão: a **7.4 é LTS**, recebe correção por mais tempo, então é a escolha mais tranquila para projeto que vai ficar no ar

---

## Criando um projeto

```bash
# mínimo: API, microsserviço ou para montar peça por peça
composer create-project symfony/skeleton:"7.4.*" meu-projeto

# aplicação web completa: soma Twig, Doctrine, formulários, segurança e testes
cd meu-projeto
composer require webapp
```

Rodar:

```bash
symfony server:start          # com a Symfony CLI
php -S localhost:8000 -t public   # só com o PHP
```

---

## A estrutura

| Pasta          | O que mora ali                                            |
|----------------|-----------------------------------------------------------|
| `bin/`         | o `console`                                               |
| `config/`      | configuração, um arquivo por pacote                       |
| `migrations/`  | mudanças no banco, versionadas                            |
| `public/`      | a **única** pasta que o servidor web enxerga              |
| `src/`         | o seu código, namespace `App\`                            |
| `templates/`   | telas em Twig                                             |
| `tests/`       | testes                                                    |
| `var/`         | cache e log, não vai para o Git                           |

---

## O caminho de uma requisição

```mermaid
flowchart LR
    A[Navegador] --> B[public/index.php]
    B --> C[Kernel]
    C --> D[Rota]
    D --> E[Firewall]
    E --> F[Controller]
    F --> G[Twig ou JSON]
    G --> H[Response]
```

No fim tudo é **Request entra, Response sai**

---

## Variáveis de ambiente

Os arquivos são lidos nesta ordem, e o de baixo vence:

| Arquivo           | Vai para o Git? | Uso                                  |
|-------------------|-----------------|--------------------------------------|
| `.env`            | sim             | valores padrão, **sem segredo**      |
| `.env.local`      | não             | o que é só da sua máquina            |
| `.env.test`       | sim             | valores dos testes                   |

Variável definida no próprio servidor ganha de todos eles, e é assim que se faz em produção

---

## Injeção de dependência

A parte que mais ajuda no dia a dia: você **pede pelo tipo** e o container entrega pronto

```php
public function __construct(
    private VooRepository $voos,
    private EntityManagerInterface $em,
) {}
```

Quem faz isso são duas linhas do `services.yaml`:

- `autowire`: descobre o que entregar pelo tipo
- `autoconfigure`: registra comando, voter e listener sozinho

---

## Comandos que eu mais uso

```bash
php bin/console about                 # versão, ambiente e fim do suporte
php bin/console debug:router          # todas as rotas
php bin/console debug:autowiring voo  # o que dá para injetar
php bin/console cache:clear
php bin/console list                  # todos os comandos
```

---

## Continua em

- [Rotas e controllers](../Desenvolvimento/rotas.md)
- [Templates com Twig](../Desenvolvimento/templates_twig.md)
- [Autenticação e autorização](../Desenvolvimento/autenticacao_autorizacao.md)
- [Testes de unidade e funcionais](../Desenvolvimento/teste_unidade_funcional.md)
- [Projeto: Airport em Symfony](../projetos/airport)
