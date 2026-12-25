#include "lista.h"

#include <stdio.h>
#include <stdlib.h>

static No *criar_no(int valor) {
    No *no = malloc(sizeof *no);
    if (no == NULL) {
        return NULL;
    }
    no->valor = valor;
    no->proximo = NULL;
    return no;
}

void lista_iniciar(Lista *lista) {
    lista->inicio = NULL;
    lista->fim = NULL;
    lista->tamanho = 0;
}

bool lista_inserir_inicio(Lista *lista, int valor) {
    No *no = criar_no(valor);
    if (no == NULL) {
        return false;
    }

    no->proximo = lista->inicio;
    lista->inicio = no;
    if (lista->fim == NULL) {
        lista->fim = no; /* era vazia: o primeiro também é o último */
    }
    lista->tamanho++;
    return true;
}

bool lista_inserir_fim(Lista *lista, int valor) {
    No *no = criar_no(valor);
    if (no == NULL) {
        return false;
    }

    if (lista->fim == NULL) {
        lista->inicio = no;
    } else {
        lista->fim->proximo = no;
    }
    lista->fim = no;
    lista->tamanho++;
    return true;
}

bool lista_remover(Lista *lista, int valor) {
    No *anterior = NULL;
    No *atual = lista->inicio;

    while (atual != NULL && atual->valor != valor) {
        anterior = atual;
        atual = atual->proximo;
    }
    if (atual == NULL) {
        return false;
    }

    if (anterior == NULL) {
        lista->inicio = atual->proximo;
    } else {
        anterior->proximo = atual->proximo;
    }
    if (atual == lista->fim) {
        lista->fim = anterior;
    }

    free(atual);
    lista->tamanho--;
    return true;
}

bool lista_contem(const Lista *lista, int valor) {
    for (const No *no = lista->inicio; no != NULL; no = no->proximo) {
        if (no->valor == valor) {
            return true;
        }
    }
    return false;
}

void lista_inverter(Lista *lista) {
    No *anterior = NULL;
    No *atual = lista->inicio;
    lista->fim = lista->inicio;

    while (atual != NULL) {
        No *proximo = atual->proximo; /* guarda antes de virar a seta */
        atual->proximo = anterior;
        anterior = atual;
        atual = proximo;
    }
    lista->inicio = anterior;
}

void lista_mostrar(const Lista *lista) {
    for (const No *no = lista->inicio; no != NULL; no = no->proximo) {
        printf("%d -> ", no->valor);
    }
    puts("NULL");
}

void lista_liberar(Lista *lista) {
    No *atual = lista->inicio;
    while (atual != NULL) {
        No *proximo = atual->proximo; /* depois do free o nó não pode mais ser lido */
        free(atual);
        atual = proximo;
    }
    lista_iniciar(lista);
}
