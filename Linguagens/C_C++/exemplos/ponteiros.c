/*
 * Exemplo prático de ponteiros
 *
 * Compilar: gcc -std=c17 -Wall -Wextra -g ponteiros.c -o ponteiros
 * Rodar:    ./ponteiros
 */

#include <stddef.h>
#include <stdio.h>

/* Recebe cópias: a troca acontece aqui dentro e se perde no fim */
static void trocar_por_valor(int a, int b) {
    int temporario = a;
    a = b;
    b = temporario;
    printf("  dentro da função:  a = %d, b = %d\n", a, b);
}

/* Recebe endereços: altera as variáveis de quem chamou */
static void trocar_por_endereco(int *a, int *b) {
    int temporario = *a;
    *a = *b;
    *b = temporario;
}

/* O array chega como ponteiro para o primeiro item, por isso o tamanho vai junto */
static int somar(const int *numeros, size_t tamanho) {
    int total = 0;
    for (size_t i = 0; i < tamanho; i++) {
        total += numeros[i];
    }
    return total;
}

/* Um retorno só não basta? O ponteiro serve de saída extra */
static int dividir(int dividendo, int divisor, int *resultado) {
    if (divisor == 0 || resultado == NULL) {
        return 0; /* falhou */
    }
    *resultado = dividendo / divisor;
    return 1; /* deu certo */
}

static int dobro(int n) { return n * 2; }
static int quadrado(int n) { return n * n; }

/* Ponteiro para função: a operação vira parâmetro, igual a um callback */
static void aplicar(int *numeros, size_t tamanho, int (*operacao)(int)) {
    for (size_t i = 0; i < tamanho; i++) {
        numeros[i] = operacao(numeros[i]);
    }
}

static void mostrar(const char *titulo, const int *numeros, size_t tamanho) {
    printf("%s", titulo);
    for (size_t i = 0; i < tamanho; i++) {
        printf(" %d", numeros[i]);
    }
    printf("\n");
}

int main(void) {
    /* & pega o endereço, * acessa o que está no endereço */
    puts("1. Endereço e conteúdo");
    int idade = 20;
    int *ponteiro = &idade;
    printf("  valor de idade:     %d\n", idade);
    printf("  endereço de idade:  %p\n", (void *)&idade);
    printf("  ponteiro guarda:    %p\n", (void *)ponteiro);
    *ponteiro = 21;
    printf("  idade alterada pelo ponteiro: %d\n", idade);

    puts("\n2. Passagem por valor e por endereço");
    int a = 1, b = 2;
    trocar_por_valor(a, b);
    printf("  depois (valor):    a = %d, b = %d\n", a, b);
    trocar_por_endereco(&a, &b);
    printf("  depois (endereço): a = %d, b = %d\n", a, b);

    puts("\n3. Array e aritmética de ponteiros");
    int numeros[] = {1, 2, 3, 4};
    size_t tamanho = sizeof(numeros) / sizeof(numeros[0]);
    /* numeros[2] é só um jeito bonito de escrever *(numeros + 2) */
    printf("  numeros[2] = %d e *(numeros + 2) = %d\n", numeros[2], *(numeros + 2));
    /* Somar 1 no ponteiro anda um int inteiro, não um byte */
    printf("  distância entre dois itens: %zu bytes\n",
           (size_t)((char *)(numeros + 1) - (char *)numeros));
    printf("  soma: %d\n", somar(numeros, tamanho));

    puts("\n4. Ponteiro como saída extra");
    int resultado = 0;
    if (dividir(10, 2, &resultado)) {
        printf("  10 / 2 = %d\n", resultado);
    }
    if (!dividir(10, 0, &resultado)) {
        puts("  10 / 0: divisão recusada");
    }

    puts("\n5. Ponteiro para função");
    aplicar(numeros, tamanho, dobro);
    mostrar("  dobro:   ", numeros, tamanho);
    aplicar(numeros, tamanho, quadrado);
    mostrar("  quadrado:", numeros, tamanho);

    /* NULL quer dizer "não aponta para nada", acessar *nulo derrubaria o programa */
    puts("\n6. Ponteiro nulo");
    int *nulo = NULL;
    if (nulo == NULL) {
        puts("  sempre conferir antes de acessar");
    }

    return 0;
}
