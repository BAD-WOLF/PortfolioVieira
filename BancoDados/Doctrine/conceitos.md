# 🧩 Doctrine (Conceitos de Verdade)

No PHP eu penso em **objetos**, no banco eu penso em **tabelas**  
O Doctrine é quem traduz de um lado para o outro, e isso se chama **ORM** (Object-Relational Mapping)

---

## As duas partes

| Pacote          | O que faz                                                             |
|-----------------|-----------------------------------------------------------------------|
| `doctrine/dbal` | conversa com o banco: conexão, SQL e diferenças entre MySQL, SQLite...|
| `doctrine/orm`  | fica em cima do DBAL e transforma linhas em objetos                   |

Dá pra usar só o DBAL, o ORM é que não vive sem ele

---

## Data Mapper x Active Record

|                             | Data Mapper (Doctrine)                    | Active Record (Eloquent)        |
|-----------------------------|-------------------------------------------|---------------------------------|
| Quem salva                  | o `EntityManager`                         | o próprio objeto, `$voo->save()`|
| A entidade conhece o banco? | não, é uma classe PHP comum               | sim, herda de um `Model`        |
| Ganho                       | regra de negócio separada e fácil de testar | menos código para começar     |

---

## O vocabulário

| Peça                | Papel                                                        |
|---------------------|--------------------------------------------------------------|
| **Entity**          | objeto com identidade, que vira linha no banco               |
| **EntityManager**   | a porta de entrada: `persist`, `remove`, `flush`             |
| **Repository**      | onde moram as buscas de uma entidade                         |
| **UnitOfWork**      | anota o que mudou e decide quais comandos rodar              |
| **DQL**             | parece SQL, mas fala de classes e propriedades               |
| **Migration**       | a mudança de estrutura do banco, versionada como código      |

---

## persist não salva

```php
$voo = new Voo(/* ... */);
$em->persist($voo); // "Doctrine, cuida desse objeto", nenhum SQL até aqui
$em->flush();       // agora sim, INSERT dentro de uma transação
```

E para **alterar** nem precisa do `persist`:

```php
$voo = $em->find(Voo::class, 1);
$voo->remarcar($novaData);
$em->flush(); // o UnitOfWork compara com o original e gera só o UPDATE necessário
```

---

## Os estados de uma entidade

| Estado       | Significa                                           |
|--------------|-----------------------------------------------------|
| **New**      | acabou de nascer com `new`, o Doctrine não conhece  |
| **Managed**  | está sendo acompanhada, mudança vira SQL no `flush` |
| **Detached** | já foi acompanhada, mas saiu (`clear`)              |
| **Removed**  | será apagada no próximo `flush`                     |

---

## Identity Map

Dentro do mesmo `EntityManager`, a mesma linha é sempre **o mesmo objeto**:

```php
$em->find(Voo::class, 1) === $em->find(Voo::class, 1); // true, e a segunda nem vai ao banco
```

---

## O problema do N+1

```php
foreach ($voos as $voo) {          // 1 consulta
    echo $voo->companhia->nome;    // + 1 para cada companhia ainda não carregada
}
```

Os relacionamentos são **lazy**, só carregam quando usados, e dentro de um laço isso vira um monte de consulta  
A solução é pedir junto, com `JOIN` **e** colocando no `SELECT`:

```php
$em->createQuery('SELECT v, c FROM App\Entity\Voo v JOIN v.companhia c')->getResult();
```

---

## Quando não usar o ORM

- Relatório pesado com soma e agrupamento: SQL com o DBAL
- Alterar milhares de linhas de uma vez: um `UPDATE` direto, em vez de carregar tudo em objetos

ORM não substitui saber SQL, por isso a pasta de [MySQL](../MySQL/fundamentos.md) vem antes

---

## Continua em

- [Mapeamento e relacionamentos](mapeamento.md)
- [Exemplo pronto para rodar](exemplos/entidade_relacionamento.php)
