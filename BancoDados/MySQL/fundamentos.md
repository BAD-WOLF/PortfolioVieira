# 🗄️ MySQL (Fundamentos)

Banco de dados relacional guarda informação em **tabelas que se relacionam**  
O código muda, o framework muda, mas os dados ficam, então vale entender o banco antes de deixar o ORM cuidar dele

---

## O que é o MySQL?

É um SGBD (Sistema Gerenciador de Banco de Dados) relacional: um servidor que recebe comandos em SQL, guarda os dados em disco e garante que as regras sejam respeitadas  
O MariaDB nasceu dele e, para o que está nesta pasta, funciona igual

---

## Os grupos de comandos

| Grupo   | Serve para               | Comandos                                 |
|---------|--------------------------|------------------------------------------|
| **DDL** | definir a estrutura      | `CREATE`, `ALTER`, `DROP`, `TRUNCATE`    |
| **DML** | mexer nos dados          | `INSERT`, `UPDATE`, `DELETE`             |
| **DQL** | consultar                | `SELECT`                                 |
| **TCL** | controlar transações     | `START TRANSACTION`, `COMMIT`, `ROLLBACK`|
| **DCL** | controlar permissões     | `GRANT`, `REVOKE`                        |

---

## Escolhendo o tipo certo

| Dado                    | Tipo                | Por quê                                                        |
|-------------------------|---------------------|----------------------------------------------------------------|
| Identificador           | `INT UNSIGNED`      | não existe id negativo                                         |
| Dinheiro                | `DECIMAL(10,2)`     | `FLOAT` arredonda, e centavo que some vira problema            |
| Texto curto             | `VARCHAR(n)`        | ocupa só o que usar                                            |
| Código de tamanho fixo  | `CHAR(3)`           | `GRU`, `SSA`, sempre 3 letras                                  |
| Data e hora             | `DATETIME`          | guarda o que foi escrito, sem converter fuso                   |
| Sim ou não              | `BOOLEAN`           | apelido de `TINYINT(1)`                                        |
| Poucas opções fixas     | `ENUM(...)`         | o banco recusa valor fora da lista                             |

E sempre `utf8mb4`, porque o `utf8` antigo do MySQL só vai até 3 bytes e quebra com emoji

---

## Restrições: o banco também valida

Validar só no PHP não basta, qualquer outro sistema (ou alguém no terminal) pode gravar direto no banco

| Restrição     | Garante que                                        |
|---------------|----------------------------------------------------|
| `PRIMARY KEY` | cada linha é única e identificável                 |
| `FOREIGN KEY` | o registro apontado existe de verdade              |
| `UNIQUE`      | não há valor repetido                              |
| `NOT NULL`    | o campo foi preenchido                             |
| `CHECK`       | a condição é respeitada, ex: `preco >= 0`          |

---

## A ordem em que o SELECT acontece

A gente escreve em uma ordem, mas o banco pensa em outra:

```
FROM / JOIN  →  WHERE  →  GROUP BY  →  HAVING  →  SELECT  →  ORDER BY  →  LIMIT
```

Isso explica duas dúvidas clássicas:

- O `WHERE` não enxerga `COUNT()` nem `SUM()`, porque o grupo ainda não existe, quem filtra grupo é o `HAVING`
- O `WHERE` não enxerga o apelido criado no `SELECT`, mas o `ORDER BY` enxerga

---

## JOINs

| JOIN         | Traz                                                             |
|--------------|------------------------------------------------------------------|
| `INNER JOIN` | só o que tem par dos dois lados                                  |
| `LEFT JOIN`  | tudo da esquerda, e `NULL` onde a direita não tem par            |
| `RIGHT JOIN` | o mesmo ao contrário, na prática se inverte a ordem e usa `LEFT` |

---

## Índices

Sem índice o banco lê a tabela inteira para achar uma linha, com índice ele vai quase direto, igual ao índice de um livro

- Ajuda no `WHERE`, no `JOIN` e no `ORDER BY`
- Custa espaço e deixa a escrita mais lenta, então não é para indexar tudo
- Em índice composto `(origem, partida)` a ordem importa: serve para buscar por `origem` ou por `origem + partida`, mas não só por `partida`
- `EXPLAIN SELECT ...` mostra se o índice está sendo usado

---

## Transações

Reservar o assento e cobrar o passageiro: ou acontecem as duas coisas, ou nenhuma

```sql
START TRANSACTION;
-- comandos
COMMIT;   -- confirma tudo
-- ou
ROLLBACK; -- desfaz tudo
```

É o tal do **ACID**:

- **Atomicidade**: tudo ou nada
- **Consistência**: as regras do banco valem no começo e no fim
- **Isolamento**: uma transação não atrapalha a outra
- **Durabilidade**: confirmou, está salvo, mesmo se a energia cair

---

## Segurança

Nunca monte SQL juntando texto do usuário, isso é a porta do **SQL Injection**:

```php
// errado
$pdo->query("SELECT * FROM passageiro WHERE email = '$email'");

// certo: o valor viaja separado do comando
$stmt = $pdo->prepare('SELECT * FROM passageiro WHERE email = :email');
$stmt->execute(['email' => $email]);
```

---

## Continua em

- [Modelagem de dados](modelagem_dados.md)
- [Consultas básicas, prontas para rodar](exemplos/consultas_basicas.sql)
