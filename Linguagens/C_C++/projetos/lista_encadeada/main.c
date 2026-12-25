#include "lista.h"

#include <stdio.h>
#include <stdlib.h>

/* Confere cada operação, e o programa termina com erro se alguma falhar */
static void conferir(const char *descricao, bool passou) {
    printf("%s %s\n", passou ? "[ok]   " : "[falha]", descricao);
    if (!passou) {
        exit(EXIT_FAILURE);
    }
}

int main(void) {
    Lista lista;
    lista_iniciar(&lista);

    conferir("remover de lista vazia devolve false", !lista_remover(&lista, 1));

    conferir("insere 20 no fim", lista_inserir_fim(&lista, 20));
    conferir("insere 30 no fim", lista_inserir_fim(&lista, 30));
    conferir("insere 10 no início", lista_inserir_inicio(&lista, 10));
    lista_mostrar(&lista);
    conferir("tem 3 itens", lista.tamanho == 3);
    conferir("contém 20", lista_contem(&lista, 20));

    lista_inverter(&lista);
    lista_mostrar(&lista);
    conferir("inverteu", lista.inicio->valor == 30 && lista.fim->valor == 10);

    conferir("remove o do meio", lista_remover(&lista, 20));
    conferir("remove o último", lista_remover(&lista, 10));
    conferir("o fim foi atualizado", lista.fim == lista.inicio);
    conferir("remove o que sobrou", lista_remover(&lista, 30));
    conferir("ficou vazia", lista.inicio == NULL && lista.fim == NULL && lista.tamanho == 0);

    conferir("aceita item depois de esvaziar", lista_inserir_fim(&lista, 40));
    lista_mostrar(&lista);

    lista_liberar(&lista);
    conferir("liberou tudo", lista.inicio == NULL && lista.tamanho == 0);
    return EXIT_SUCCESS;
}
