#ifndef LISTA_H
#define LISTA_H

#include <stdbool.h>
#include <stddef.h>

typedef struct No {
    int valor;
    struct No *proximo;
} No;

typedef struct {
    No *inicio;
    No *fim;
    size_t tamanho;
} Lista;

/* Deixa a lista vazia e pronta para uso */
void lista_iniciar(Lista *lista);

/* As inserções devolvem false quando o sistema não tem memória */
bool lista_inserir_inicio(Lista *lista, int valor);
bool lista_inserir_fim(Lista *lista, int valor);

/* Remove a primeira ocorrência, false quando o valor não existe */
bool lista_remover(Lista *lista, int valor);

bool lista_contem(const Lista *lista, int valor);
void lista_inverter(Lista *lista);
void lista_mostrar(const Lista *lista);

/* Devolve a memória de todos os nós, a lista volta a ficar vazia */
void lista_liberar(Lista *lista);

#endif
