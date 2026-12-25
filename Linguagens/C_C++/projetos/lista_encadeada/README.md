# Lista Encadeada

Uma lista feita na mão, em C, sem biblioteca pronta  
É o exercício que junta ponteiro, struct e memória dinâmica no mesmo lugar

---

## A ideia

```
inicio                     fim
  ↓                         ↓
[10 | •] → [20 | •] → [30 | NULL]
```

Cada nó guarda o valor e o endereço do próximo, e os nós ficam espalhados pela memória

| Operação             | Lista encadeada | Array                      |
|----------------------|-----------------|----------------------------|
| Inserir no início    | `O(1)`          | `O(n)`, empurra todo mundo |
| Inserir no fim       | `O(1)`, por causa do ponteiro `fim` | `O(1)` se tiver espaço |
| Buscar um valor      | `O(n)`          | `O(n)`                     |
| Acessar pela posição | `O(n)`          | `O(1)`                     |

---

## Como rodar

```bash
make rodar     # compila e confere todas as operações
make memoria   # roda no valgrind, falha se vazar memória
make limpar
```

---

## Estrutura

- `lista.h`: o que a lista oferece
- `lista.c`: como ela faz
- `main.c`: usa e confere cada operação

---
