# Matheus Vieira · Portfólio de Estudos e Projetos

[![CI](https://github.com/BAD-WOLF/PortfolioVieira/actions/workflows/ci.yml/badge.svg?branch=develop)](https://github.com/BAD-WOLF/PortfolioVieira/actions/workflows/ci.yml)

Sou desenvolvedor full stack, com foco em **PHP e Symfony**, e este repositório é o caminho que eu fiz até aqui: do `Hello, World!` até uma aplicação com banco de dados, login, permissões e testes  
É como um caderno de anotações, só que público, bem estruturado e com código que roda

[Site](https://bad-wolf.github.io) · [LinkedIn](https://www.linkedin.com/in/matheu-vieira) · [GitHub](https://github.com/BAD-WOLF) · [E-mail](mailto:matheusviaira160@gmail.com)

---

## Se você tem 5 minutos

| Olhe                                                                      | Para ver                                                              |
|---------------------------------------------------------------------------|-----------------------------------------------------------------------|
| [Airport em Symfony](PHP/Symfony/projetos/airport)                        | aplicação completa: Doctrine, Twig, voter, API e testes               |
| [Airport em PHP puro](PHP/OrientacaoObjetos/projetos/airport)             | onde ela começou: MVC e Property Hooks do PHP 8.4, sem framework      |
| [Banco do aeroporto](BancoDados/MySQL/modelagem_dados.md)                 | modelagem, normalização e as regras garantidas pelo próprio banco     |
| [Lista encadeada em C](Linguagens/C_C++/projetos/lista_encadeada)         | ponteiro e memória na mão, conferidos com valgrind                    |

---

## O mesmo aeroporto, do começo ao fim

Um assunto só atravessa o repositório, para dar pra comparar cada etapa com a anterior:

```mermaid
flowchart LR
    A["PHP puro<br>MVC e Property Hooks"] --> B["MySQL<br>modelagem e consultas"]
    B --> C["Doctrine<br>entidades"]
    C --> D["Symfony<br>login, voter, API e testes"]
    A --> E["Docker<br>aplicação e banco"]
    B --> E
```

---

## O caminho

### 1. PHP

- [Fundamentos](PHP/Fundamentos): [Hello World por baixo dos panos](PHP/Fundamentos/exemplos/hello_world), [functions e escopo](PHP/Fundamentos/exemplos/functions), [calculadora](PHP/Fundamentos/projetos/calculator_procedural) e [média](PHP/Fundamentos/projetos/caucular_media)
- [Orientação a Objetos](PHP/OrientacaoObjetos): os quatro pilares em código, [user-system](PHP/OrientacaoObjetos/projetos/user-system) e [airport](PHP/OrientacaoObjetos/projetos/airport)

### 2. Banco de Dados

- [MySQL](BancoDados/MySQL/fundamentos.md): [modelagem](BancoDados/MySQL/modelagem_dados.md) e [consultas prontas para rodar](BancoDados/MySQL/exemplos/consultas_basicas.sql)
- [Doctrine](BancoDados/Doctrine/conceitos.md): [mapeamento](BancoDados/Doctrine/mapeamento.md) e [relacionamentos na prática](BancoDados/Doctrine/exemplos/entidade_relacionamento.php)

### 3. Symfony

- [Instalação e configuração](PHP/Symfony/InstalacaoConfiguracao/setup.md)
- [Rotas](PHP/Symfony/Desenvolvimento/rotas.md), [Twig](PHP/Symfony/Desenvolvimento/templates_twig.md), [autenticação e autorização](PHP/Symfony/Desenvolvimento/autenticacao_autorizacao.md) e [testes](PHP/Symfony/Desenvolvimento/teste_unidade_funcional.md)
- Projeto: [Airport em Symfony](PHP/Symfony/projetos/airport)

### 4. Web

- [HTML e CSS](Web/HTML_CSS): conceitos e o [meu site](https://github.com/BAD-WOLF/bad-wolf.github.io) como exemplo
- [JavaScript](Web/JavaScript): [DOM](Web/JavaScript/exemplos/manipulacao_dom.html) e [assíncrono com fetch](Web/JavaScript/exemplos/assincrono.html)

### 5. Ferramentas

- [Git](Ferramentas/Git/conceitos.md): [comandos do dia a dia](Ferramentas/Git/exemplos/comandos_basicos.md) e [GitFlow](Ferramentas/Git/GitFlow.md)
- [Docker](Ferramentas/Docker/conceitos.md): [containers](Ferramentas/Docker/containers.md), [Dockerfile](Ferramentas/Docker/exemplos/Dockerfile) e [Compose](Ferramentas/Docker/exemplos/compose.yaml)

### 6. Conceitos avançados

- [Arquitetura de software](ConceitosAvancados/arquitetura_software.md) e [desenvolvimento ágil](ConceitosAvancados/desenvolvimento_agil.md)
- [Padrões de projeto](ConceitosAvancados/padroes_projeto.md), com [exemplos em PHP](ConceitosAvancados/exemplos)
- [Testes de software](ConceitosAvancados/testes_software.md)

### 7. Outras linguagens

- [C e C++](Linguagens/C_C++/fundamentos.md): [ponteiros](Linguagens/C_C++/exemplos/ponteiros.c), [memória dinâmica](Linguagens/C_C++/memoria_dinamica.md) e [lista encadeada](Linguagens/C_C++/projetos/lista_encadeada)
- [Python](Linguagens/Python/fundamentos.md): [listas e dicionários](Linguagens/Python/exemplos/listas_dicionarios.py) e [calculadora orientada a objetos](Linguagens/Python/projetos/calculadora_oop.py)

---

## Projetos fora daqui

Este repositório é o estudo, e estes são os projetos em que ele é usado:

| Projeto | Stack | O que é |
|---|---|---|
| [StreamVibe](https://github.com/BAD-WOLF/StreamVibe) | PHP, Symfony, API Platform, Doctrine | API de uma plataforma de séries e filmes |
| [react-front-streamvibe](https://github.com/BAD-WOLF/react-front-streamvibe) | React, TypeScript | o front do StreamVibe |
| [BotSeguradora](https://github.com/BAD-WOLF/BotSeguradora) | TypeScript, Baileys | atendimento automático e agendamento pelo WhatsApp |
| [github-agent](https://github.com/BAD-WOLF/github-agent) | TypeScript, OpenAI, Weaviate | agente que responde Issues e Discussions usando RAG |
| [SafeOnionStreamServer](https://github.com/BAD-WOLF/SafeOnionStreamServer) | Rust | back-end de streaming |

---

## Rodando

```bash
git clone --recurse-submodules https://github.com/BAD-WOLF/PortfolioVieira.git
cd PortfolioVieira/PHP/Symfony/projetos/airport
composer install
php bin/console doctrine:migrations:migrate -n
php bin/console app:voos:exemplo
php -S localhost:8000 -t public
```

Precisa do PHP 8.4, e cada pasta explica como rodar o que é dela  
Para ver a aplicação em PHP puro junto com o MySQL, sem instalar nada além do Docker:

```bash
cd Ferramentas/Docker/exemplos
docker compose up -d --build --wait
```

---

## Como eu trabalho aqui

- **GitFlow**: cada assunto nasce em uma `feature/*`, passa pela `develop` e chega na `master` com uma tag
- **Commits padronizados**: `feat: 🎸`, `fix: 🐛`, `docs: ✏️`, e o histórico conta a evolução
- **CI**: a cada push o [GitHub Actions](.github/workflows/ci.yml) roda os exemplos, os testes, o valgrind e o Docker

---

## Está sempre em construção

Sempre que possível eu reviso, melhoro e adiciono coisa nova  
Se você tiver qualquer ideia, feedback ou crítica construtiva, é só chamar

Vlw por passar por aqui! Espero que alguma parte desse conteúdo possa te ajudar também 🚀

---
