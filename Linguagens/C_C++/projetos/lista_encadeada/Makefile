CC     ?= gcc
CFLAGS ?= -std=c17 -Wall -Wextra -g

lista: main.c lista.c lista.h
	$(CC) $(CFLAGS) main.c lista.c -o lista

.PHONY: rodar memoria limpar

rodar: lista
	./lista

memoria: lista
	valgrind --leak-check=full --error-exitcode=1 ./lista

limpar:
	rm -f lista
