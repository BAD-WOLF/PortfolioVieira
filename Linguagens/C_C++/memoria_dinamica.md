# Memória Dinâmica

Quando o tamanho só é conhecido com o programa rodando, a memória é pedida na hora  
Em C quem pede é quem devolve, não existe garbage collector limpando atrás

---

## Stack x Heap

|                 | Stack (pilha)                        | Heap                                   |
|-----------------|--------------------------------------|----------------------------------------|
| Guarda          | variáveis locais e chamadas de função| o que foi pedido com `malloc`          |
| Quem libera     | sozinha, quando a função termina     | **você**, com `free`                   |
| Tamanho         | pequeno (8 MB é comum no Linux)      | o que o sistema tiver                  |
| Velocidade      | muito rápida                         | mais lenta                             |
| Erro clássico   | *stack overflow*                     | *memory leak*                          |

O estouro de pilha da recursão infinita, que comentei em [functions](../../PHP/Fundamentos/exemplos/functions/README.md), é essa pilha aqui

---

## As quatro funções

| Função               | Faz                                                          |
|----------------------|--------------------------------------------------------------|
| `malloc(n)`          | reserva `n` bytes, com **lixo** dentro                       |
| `calloc(qtd, n)`     | reserva `qtd * n` bytes já zerados                           |
| `realloc(ptr, n)`    | muda o tamanho, e pode **mudar o endereço**                  |
| `free(ptr)`          | devolve                                                      |

```c
int *notas = malloc(quantidade * sizeof *notas);
if (notas == NULL) {
    return 1; // o sistema pode recusar
}

// ... usa ...

free(notas);
notas = NULL; // assim ninguém usa sem querer
```

O `sizeof *notas` acompanha o tipo da variável, se um dia ela virar `double *` a conta continua certa

### O cuidado do realloc

```c
// errado: se falhar devolve NULL, e o endereço antigo se perde
notas = realloc(notas, novo_tamanho);

// certo
int *maior = realloc(notas, novo_tamanho);
if (maior == NULL) {
    free(notas);
    return 1;
}
notas = maior;
```

---

## Os erros clássicos

| Erro               | O que é                                    | Consequência                              |
|--------------------|--------------------------------------------|-------------------------------------------|
| **Memory leak**    | esquecer o `free`                          | o consumo só cresce                       |
| **Use after free** | usar depois de liberar                     | funciona às vezes, e quebra no pior dia   |
| **Double free**    | liberar duas vezes                         | corrompe o heap                           |
| **Buffer overflow**| escrever além do que pediu                 | estraga dados vizinhos, falha de segurança|
| **Devolver endereço local** | `return &variavel_local;`         | aponta para memória que já não vale       |

---

## Quem encontra esses erros

```bash
# acusa vazamento e acesso inválido, com a linha
valgrind --leak-check=full ./programa

# o mesmo tipo de verificação, embutida na compilação
gcc -g -fsanitize=address,undefined programa.c -o programa
```

---

## Na prática

A [lista encadeada](projetos/lista_encadeada) usa tudo daqui: cada nó é um `malloc`, e cada um precisa do seu `free`

---
