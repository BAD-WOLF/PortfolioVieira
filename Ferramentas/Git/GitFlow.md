# GitFlow

GitFlow é um **modelo de branches**, um combinado de onde cada tipo de trabalho nasce e para onde ele volta  
Não é um recurso do Git, é organização

---

## As branches

| Branch      | Vida       | Nasce de  | Volta para           | Para que serve                         |
|-------------|------------|-----------|----------------------|----------------------------------------|
| `master`    | permanente | -         | -                    | o que está publicado, sempre com tag   |
| `develop`   | permanente | `master`  | -                    | onde as features se encontram          |
| `feature/*` | curta      | `develop` | `develop`            | uma funcionalidade ou um assunto       |
| `release/*` | curta      | `develop` | `master` e `develop` | os últimos ajustes antes de publicar   |
| `hotfix/*`  | curta      | `master`  | `master` e `develop` | corrigir algo que quebrou em produção  |

---

## O desenho

```mermaid
%%{init: {'gitGraph': {'mainBranchName': 'master'}}}%%
gitGraph
   commit id: "Initial commit"
   branch develop
   commit id: "estrutura"
   branch feature/voos
   commit id: "feat: model"
   commit id: "feat: listagem"
   checkout develop
   merge feature/voos
   branch release/1.1.0
   commit id: "docs: changelog"
   checkout master
   merge release/1.1.0 tag: "1.1.0"
   checkout develop
   merge release/1.1.0
```

---

## Na prática

### Feature

```bash
git switch develop
git switch -c feature/voos
# ... commits ...
git switch develop
git merge --no-ff feature/voos
git branch -d feature/voos
```

O `--no-ff` obriga o commit de merge, e assim dá pra ver no gráfico onde a feature começou e terminou

### Release

```bash
git switch -c release/1.1.0 develop
# ... só ajuste final, nada de funcionalidade nova ...
git switch master
git merge --no-ff release/1.1.0
git tag -a 1.1.0 -m "listagem de voos"
git switch develop
git merge 1.1.0
git branch -d release/1.1.0
git push origin master develop 1.1.0
```

### A tag sai sozinha (CD)

Neste repositório o fim da release é automático, pelo [release.yml](../../.github/workflows/release.yml):

1. Abro um Pull Request de `release/1.2.0` para a `master`
2. Faço o merge
3. O GitHub Actions testa o commit que entrou na `master`, cria a tag `1.2.0`, publica a release com as notas e apaga a branch

O número vem do **nome da branch**, e se algum teste falhar nada é publicado  
Também dá pra rodar na mão, em *Actions → Release → Run workflow*, informando a versão

Falta só trazer a tag de volta para a `develop`, com um Pull Request

### Com a extensão git-flow

Os mesmos passos, em menos comandos:

```bash
git flow init
git flow feature start voos
git flow feature finish voos
git flow release start 1.1.0
git flow release finish 1.1.0
```

> Em projeto com time, no lugar do `feature finish` eu publico a branch e abro um **Pull Request**, porque o merge na mão pula a revisão e a CI

---

## Versionamento semântico

A tag segue `MAIOR.MENOR.CORREÇÃO`:

| Número     | Sobe quando                                 | Exemplo           |
|------------|---------------------------------------------|-------------------|
| `MAIOR`    | quebra algo para quem já usa                | `1.4.2` → `2.0.0` |
| `MENOR`    | entra coisa nova sem quebrar nada           | `1.4.2` → `1.5.0` |
| `CORREÇÃO` | só conserto                                 | `1.4.2` → `1.4.3` |

---

## Quando vale a pena?

- **Vale** quando o projeto tem versões, homologação antes de publicar ou mais de uma versão viva
- **Pesa** quando o deploy acontece várias vezes por dia, aí um fluxo só com `main` e branches curtas (GitHub Flow ou trunk-based) resolve com menos passos

Este repositório usa GitFlow, dá pra ver com:

```bash
git log --oneline --graph --all
```

---
