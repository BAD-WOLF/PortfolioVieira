# Comandos do Dia a Dia

Cola rápida, separada pelo que você quer fazer

---

## Começar

```bash
git config --global user.name  "Seu Nome"
git config --global user.email "voce@example.com"

git init                      # cria um repositório na pasta atual
git clone <url>               # baixa um repositório que já existe
git clone --recurse-submodules <url>   # baixa junto os submódulos (este repositório tem um)
```

---

## Salvar o trabalho

```bash
git status                    # o que mudou e o que está no staging
git diff                      # mudanças que ainda NÃO estão no staging
git diff --staged             # mudanças que vão entrar no próximo commit

git add arquivo.php           # separa um arquivo
git add -p                    # separa pedaço por pedaço
git commit -m "feat: 🎸 cadastro de voos"
```

---

## Branches

```bash
git switch -c feature/voos    # cria a branch e já entra nela
git switch develop            # volta para uma branch que existe
git branch                    # lista as branches locais
git merge --no-ff feature/voos   # junta mantendo o commit de merge
git branch -d feature/voos    # apaga a branch, só se já foi mesclada
```

---

## Falar com o servidor

```bash
git fetch                     # baixa as novidades sem mexer nos seus arquivos
git pull origin develop       # fetch + merge
git push -u origin feature/voos   # primeira vez: publica e liga a branch
git push                      # depois disso, só isso
git push origin 1.2.0         # tag não vai junto com o push normal
```

---

## Ver o histórico

```bash
git log --oneline --graph --all   # o desenho das branches
git show <hash>                   # o que um commit mudou
git blame arquivo.php             # quem mexeu em cada linha, e em qual commit
git log -S "calcularMedia"        # commits que colocaram ou tiraram esse texto
```

---

## Desfazer (a parte que todo mundo esquece)

| Situação                                         | Comando                          | Perde trabalho? |
|--------------------------------------------------|----------------------------------|-----------------|
| Tirar um arquivo do staging                      | `git restore --staged arquivo`   | não             |
| Jogar fora mudanças que não foram commitadas     | `git restore arquivo`            | **sim**         |
| Corrigir o último commit, ainda não publicado    | `git commit --amend`             | não             |
| Desfazer o último commit e manter as mudanças    | `git reset --soft HEAD~1`        | não             |
| Desfazer o último commit e apagar as mudanças    | `git reset --hard HEAD~1`        | **sim**         |
| Desfazer um commit **já publicado**              | `git revert <hash>`              | não             |

O `revert` cria um commit novo que faz o contrário, então ninguém que já baixou o histórico é prejudicado

### Apaguei um commit sem querer

```bash
git reflog                    # tudo por onde o HEAD já passou
git switch -c resgate <hash>  # volta para o commit perdido em uma branch nova
```

O reflog é local e expira com o tempo, então é um resgate, não um backup

---

## Guardar para depois

```bash
git stash -u -m "tentativa do filtro"   # guarda tudo, até arquivo novo
git stash list
git stash pop                           # devolve e tira da pilha
```

---
