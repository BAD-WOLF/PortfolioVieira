# ⚙️ C e C++ (Fundamentos)

PHP, Python e JavaScript escondem a máquina, C não esconde nada  
Estudar C é entender o que as outras linguagens fazem por você, e o interpretador do PHP, por exemplo, é escrito em C

---

## Do código ao executável

```
fonte.c → pré-processador → compilador → montador → linker → executável
```

| Etapa             | O que faz                                                   |
|-------------------|-------------------------------------------------------------|
| **Pré-processador** | resolve `#include` e `#define`                            |
| **Compilador**      | traduz C para assembly                                    |
| **Montador**        | traduz assembly para código de máquina (`.o`)             |
| **Linker**          | junta os `.o` e as bibliotecas em um executável           |

```bash
gcc -std=c17 -Wall -Wextra -g ponteiros.c -o ponteiros
./ponteiros
```

O `-Wall -Wextra` liga os avisos, e em C aviso costuma ser bug de verdade  
O `-g` guarda informação para o `gdb` e o `valgrind` mostrarem a linha certa

---

## Tipos

| Tipo       | Tamanho comum (Linux 64 bits) | Formato no `printf` |
|------------|-------------------------------|---------------------|
| `char`     | 1 byte                        | `%c`                |
| `int`      | 4 bytes                       | `%d`                |
| `long`     | 8 bytes                       | `%ld`               |
| `float`    | 4 bytes                       | `%f`                |
| `double`   | 8 bytes                       | `%f`                |
| ponteiro   | 8 bytes                       | `%p`                |
| `size_t`   | 8 bytes                       | `%zu`               |

O tamanho **depende da plataforma**, quem garante é o `sizeof`  
Quando o tamanho precisa ser exato, use `<stdint.h>`: `int32_t`, `uint8_t`

---

## String não existe

Em C, string é um array de `char` terminado em `'\0'`

```c
char nome[] = "Ana";  // 4 bytes: 'A' 'n' 'a' '\0'
```

- Esquecer o espaço do `'\0'` é um dos erros mais comuns
- `==` compara **endereços**, para comparar o texto é `strcmp(a, b) == 0`
- Para montar texto use `snprintf`, que respeita o tamanho do destino, e nunca `gets`

---

## Struct

Agrupa dados, é o mais perto de objeto que C tem, só que sem métodos

```c
typedef struct {
    char numero[8];
    double preco;
} Voo;

Voo voo = {"VT101", 450.0};
Voo *ponteiro = &voo;

voo.preco;        // acesso direto
ponteiro->preco;  // acesso por ponteiro, o mesmo que (*ponteiro).preco
```

---

## Passagem de parâmetro

Em C tudo é passado **por valor**, a função sempre recebe uma cópia  
Para alterar a variável de quem chamou, a cópia que se passa é a do **endereço** dela, e isso está em [ponteiros.c](exemplos/ponteiros.c)

É o mesmo efeito do `&` no PHP, que está no exemplo de [functions](../../PHP/Fundamentos/exemplos/functions/functions.php), só que aqui o endereço aparece

---

## E o C++?

C++ nasceu do C e acrescentou o que falta para projetos grandes:

| Assunto    | C                    | C++                                          |
|------------|----------------------|----------------------------------------------|
| Objetos    | `struct` e funções   | `class`, herança e polimorfismo              |
| Texto      | `char[]`             | `std::string`                                |
| Lista      | array ou `malloc`    | `std::vector`                                |
| Memória    | `malloc` e `free`    | destrutores (RAII) e `std::unique_ptr`       |
| Referência | só ponteiro          | ponteiro e referência (`int &x`)             |
| Genérico   | macro ou `void *`    | `template`                                   |

A ideia que mais muda é o **RAII**: o recurso é liberado sozinho quando o objeto sai do escopo, sem depender de alguém lembrar do `free`

---

## Continua em

- [Ponteiros na prática](exemplos/ponteiros.c)
- [Memória dinâmica](memoria_dinamica.md)
- [Projeto: lista encadeada](projetos/lista_encadeada)
