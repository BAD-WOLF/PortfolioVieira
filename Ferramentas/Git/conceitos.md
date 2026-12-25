# 🌿 Git (Conceitos de Verdade)

Git não é só `add`, `commit` e `push`  
é o **histórico de decisões** do projeto  
quem lê o `git log` depois tem que entender o que mudou e **por que** mudou

---

## O que é Git?

Git é um sistema de controle de versão **distribuído**, ou seja, cada clone tem o histórico inteiro, não só a última versão  
Dá pra commitar, criar branch e ver o histórico sem internet, a rede só entra no `fetch`, `pull` e `push`

> Git é a ferramenta, GitHub é um lugar onde o repositório fica hospedado

---

## As três áreas

| Área                    | O que é                                             | Como chega lá  |
|-------------------------|-----------------------------------------------------|----------------|
| **Working directory**   | os arquivos na sua pasta, do jeito que estão agora  | editando       |
| **Staging area (index)**| o que foi separado para o próximo commit            | `git add`      |
| **Repositório (.git)**  | o que já virou histórico                            | `git commit`   |

O staging existe para você **escolher** o que entra no commit  
Mexeu em duas coisas diferentes? São dois commits, e o `git add -p` separa até partes do mesmo arquivo

---

## O que é um commit por baixo dos panos?

Um commit **não guarda a diferença** entre os arquivos, ele aponta para uma foto do projeto inteiro naquele momento  
Tudo dentro do `.git` são objetos identificados por um hash do próprio conteúdo:

| Objeto   | Guarda                                                    |
|----------|-----------------------------------------------------------|
| `blob`   | o conteúdo de um arquivo                                  |
| `tree`   | uma pasta: nomes apontando para blobs e outras trees      |
| `commit` | uma tree, o commit pai, autor, data e mensagem            |
| `tag`    | um nome fixo para um commit, com autor e mensagem (anotada) |

Dá pra ver com os próprios olhos:

```bash
git cat-file -p HEAD          # mostra a tree, o pai, o autor e a mensagem
git cat-file -p 'HEAD^{tree}' # mostra os arquivos e pastas daquele commit
```

Como o hash depende do conteúdo **e do pai**, mudar um commit antigo muda todos os que vêm depois dele  
É por isso que reescrever histórico já publicado dá problema para quem já baixou

---

## Branch é só um ponteiro

Uma branch é um arquivo com o hash de um commit, só isso  
Por isso criar uma é instantâneo, nada é copiado  
O `HEAD` diz em qual branch você está agora

---

## Merge x Rebase

| | `merge` | `rebase` |
|---|---|---|
| O que faz | junta as duas linhas em um commit de merge | reaplica seus commits em cima da outra branch |
| Histórico | mostra o que aconteceu de verdade | fica em linha reta |
| Hash dos commits | não muda | **muda** |
| Quando usar | para integrar branch compartilhada | para arrumar a sua branch local antes de publicar |

**Regra:** nunca dê rebase em commit que outra pessoa já pode ter baixado

---

## Conflito não é erro

Conflito acontece quando as duas branches mudaram o mesmo trecho, e o Git não tem como adivinhar qual vale:

```
<<<<<<< HEAD
$portas = 4;
=======
$portas = 5;
>>>>>>> feature/novo-carro
```

1. Abre o arquivo e decide o resultado final (pode ser um, o outro ou uma mistura)
2. Apaga os marcadores `<<<<<<<`, `=======` e `>>>>>>>`
3. `git add arquivo` e `git commit`

Se bater a dúvida, `git merge --abort` volta tudo para antes do merge

---

## Mensagem de commit

Aqui no repositório eu sigo o **Conventional Commits** com emoji, no formato do `git-cz`:

| Tipo          | Quando                                       |
|---------------|----------------------------------------------|
| `feat: 🎸`     | algo novo                                    |
| `fix: 🐛`      | correção de bug                              |
| `docs: ✏️`     | só documentação                              |
| `refactor: 💡` | muda o código sem mudar o comportamento      |
| `test: 💍`     | testes                                       |
| `chore: 🤖`    | manutenção, dependência, configuração        |
| `ci: 🎡`       | integração contínua                          |

O título diz **o que** mudou, e o corpo do commit diz o **porquê** ou lista as partes

---

## Continua em

- [Comandos do dia a dia](exemplos/comandos_basicos.md)
- [GitFlow, o fluxo que organiza este repositório](GitFlow.md)
