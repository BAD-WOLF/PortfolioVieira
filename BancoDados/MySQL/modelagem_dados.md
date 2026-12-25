# Modelagem de Dados

Modelar é entender o negócio **antes** de criar tabela  
Aqui o exemplo é o mesmo aeroporto do [Airport Project](../../PHP/OrientacaoObjetos/projetos/airport), agora guardado em um banco

---

## Os três níveis

| Modelo         | Pergunta que responde                    | Resultado                          |
|----------------|------------------------------------------|------------------------------------|
| **Conceitual** | o que existe no negócio?                 | entidades e relacionamentos        |
| **Lógico**     | como isso vira tabela?                   | colunas, chaves, normalização      |
| **Físico**     | como fica neste banco?                   | tipos, índices, `CREATE TABLE`     |

---

## 1. Conceitual

Em português, sem pensar em banco:

- Uma **companhia** opera vários **voos**, e cada voo é de uma companhia
- Um **voo** sai de um **aeroporto** e chega em outro
- Um **passageiro** pode estar em vários voos, e um voo leva vários passageiros
- Em cada voo o passageiro tem um **assento**, e o mesmo assento não pode ser vendido duas vezes

---

## 2. Lógico

```mermaid
erDiagram
    COMPANHIA  ||--o{ VOO     : opera
    AEROPORTO  ||--o{ VOO     : "é origem de"
    AEROPORTO  ||--o{ VOO     : "é destino de"
    VOO        ||--o{ RESERVA : tem
    PASSAGEIRO ||--o{ RESERVA : faz

    COMPANHIA {
        int id PK
        string nome UK
    }
    AEROPORTO {
        char codigo PK "ex: GRU"
        string nome
        string cidade
    }
    VOO {
        int id PK
        string numero
        int companhia_id FK
        char origem FK
        char destino FK
        datetime partida
        decimal preco
    }
    PASSAGEIRO {
        int id PK
        string nome
        string email UK
    }
    RESERVA {
        int voo_id PK, FK
        int passageiro_id PK, FK
        string assento
        enum situacao
    }
```

### Como cada relacionamento vira tabela

| Relacionamento | Onde fica a chave estrangeira              | Aqui                       |
|----------------|--------------------------------------------|----------------------------|
| 1:N            | no lado do **N**                           | `voo.companhia_id`         |
| N:N            | em uma **tabela no meio**                  | `reserva`                  |
| 1:1            | em um dos lados, com `UNIQUE`              | não apareceu neste caso    |

A tabela do meio não é só uma ligação, `reserva` tem dados próprios (assento e situação)

---

## Normalização

É tirar repetição para que cada informação more em **um lugar só**

Imagina tudo em uma tabela:

| voo   | companhia | origem | cidade_origem | passageiros |
|-------|-----------|--------|---------------|-------------|
| VT101 | Vieira Air | GRU   | Guarulhos     | Ana, Bruno  |
| VT202 | Vieira Air | GRU   | Guarulhos     | Carla       |

- **1ª Forma Normal**: um valor por campo, `Ana, Bruno` na mesma célula não pode, cada um vira uma linha
- **2ª Forma Normal**: em chave composta, cada coluna depende da chave **inteira**, o nome do passageiro depende só do passageiro, então sai de `reserva`
- **3ª Forma Normal**: coluna que não é chave não depende de outra que também não é, `cidade_origem` depende do aeroporto e não do voo, então vai para `aeroporto`

Sem isso, mudar o nome de uma companhia seria mexer em centenas de linhas e torcer para não esquecer nenhuma

> Às vezes se repete dado de propósito para ganhar velocidade em relatório (desnormalização), mas é uma decisão consciente, depois de medir

---

## 3. Físico

O `CREATE TABLE` completo está em [consultas_basicas.sql](exemplos/consultas_basicas.sql)  
As decisões que valem comentar:

- `aeroporto` usa o código de 3 letras como chave, porque ele já é único e não muda
- `UNIQUE (voo_id, assento)` faz **o banco** impedir a venda dupla do assento, mesmo com duas pessoas clicando ao mesmo tempo
- `CHECK (origem <> destino)` impede voo que não vai a lugar nenhum
- `ON DELETE CASCADE` só da reserva para o voo, apagar uma companhia que tem voos é recusado

---

## Convenções que eu uso

- Tabela no singular e em `snake_case`: `voo`, não `Voos`
- Chave estrangeira com o nome do que aponta: `companhia_id`
- Nada de nome genérico como `dados`, `info` ou `campo1`

---
