-- Consultas básicas em cima do banco do aeroporto
-- A modelagem está explicada em ../modelagem_dados.md
--
-- Como rodar (o banco é recriado do zero toda vez):
--   mysql -u root -p < consultas_basicas.sql

DROP DATABASE IF EXISTS aeroporto_estudo;
CREATE DATABASE aeroporto_estudo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aeroporto_estudo;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 1. Estrutura (DDL)
-- ---------------------------------------------------------------

CREATE TABLE companhia (
    id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE aeroporto (
    codigo CHAR(3) PRIMARY KEY,
    nome   VARCHAR(120) NOT NULL,
    cidade VARCHAR(80)  NOT NULL
);

CREATE TABLE voo (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero       VARCHAR(10)   NOT NULL,
    companhia_id INT UNSIGNED  NOT NULL,
    origem       CHAR(3)       NOT NULL,
    destino      CHAR(3)       NOT NULL,
    partida      DATETIME      NOT NULL,
    preco        DECIMAL(10,2) NOT NULL,

    CONSTRAINT fk_voo_companhia FOREIGN KEY (companhia_id) REFERENCES companhia (id),
    CONSTRAINT fk_voo_origem    FOREIGN KEY (origem)       REFERENCES aeroporto (codigo),
    CONSTRAINT fk_voo_destino   FOREIGN KEY (destino)      REFERENCES aeroporto (codigo),
    CONSTRAINT ck_voo_rota      CHECK (origem <> destino),
    CONSTRAINT ck_voo_preco     CHECK (preco >= 0),

    -- O mesmo número pode se repetir em outro dia, mas não no mesmo horário
    UNIQUE KEY uk_voo_partida (numero, partida),
    -- A busca mais comum: o que sai deste aeroporto a partir de tal hora
    KEY ix_voo_origem_partida (origem, partida)
);

CREATE TABLE passageiro (
    id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome  VARCHAR(120) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE
);

CREATE TABLE reserva (
    voo_id        INT UNSIGNED NOT NULL,
    passageiro_id INT UNSIGNED NOT NULL,
    assento       VARCHAR(4)   NOT NULL,
    situacao      ENUM('pendente', 'confirmada') NOT NULL DEFAULT 'pendente',

    PRIMARY KEY (voo_id, passageiro_id),
    -- Quem impede a venda dupla do assento é o banco
    UNIQUE KEY uk_reserva_assento (voo_id, assento),
    CONSTRAINT fk_reserva_voo        FOREIGN KEY (voo_id)        REFERENCES voo (id) ON DELETE CASCADE,
    CONSTRAINT fk_reserva_passageiro FOREIGN KEY (passageiro_id) REFERENCES passageiro (id)
);

-- ---------------------------------------------------------------
-- 2. Dados (DML)
-- ---------------------------------------------------------------

INSERT INTO companhia (nome) VALUES ('Vieira Air'), ('Bahia Linhas Aéreas'), ('Sem Voo Ainda');

INSERT INTO aeroporto (codigo, nome, cidade) VALUES
    ('GRU', 'Aeroporto Internacional de Guarulhos', 'Guarulhos'),
    ('SSA', 'Aeroporto Internacional de Salvador',  'Salvador'),
    ('GIG', 'Aeroporto Internacional do Galeão',    'Rio de Janeiro');

INSERT INTO voo (numero, companhia_id, origem, destino, partida, preco) VALUES
    ('VT101', 1, 'GRU', 'SSA', '2030-01-10 08:00:00', 450.00),
    ('VT202', 1, 'GRU', 'GIG', '2030-01-10 14:30:00', 220.50),
    ('BA303', 2, 'SSA', 'GRU', '2030-01-11 09:15:00', 480.00),
    ('BA404', 2, 'SSA', 'GIG', '2030-01-12 19:00:00', 390.90);

INSERT INTO passageiro (nome, email) VALUES
    ('Ana Souza',   'ana@example.com'),
    ('Bruno Lima',  'bruno@example.com'),
    ('Carla Dias',  'carla@example.com');

INSERT INTO reserva (voo_id, passageiro_id, assento, situacao) VALUES
    (1, 1, '1A', 'confirmada'),
    (1, 2, '1B', 'pendente'),
    (2, 3, '2C', 'confirmada'),
    (3, 1, '1A', 'confirmada');

-- ---------------------------------------------------------------
-- 3. Consultando (DQL)
-- ---------------------------------------------------------------

-- Só as colunas necessárias, em vez de SELECT *
SELECT numero, origem, destino, partida FROM voo;

-- Filtrando e ordenando
SELECT numero, preco
FROM voo
WHERE origem = 'GRU' AND preco < 500
ORDER BY preco DESC;

-- Intervalo de datas: maior ou igual ao começo e MENOR que o dia seguinte
SELECT numero, partida
FROM voo
WHERE partida >= '2030-01-10' AND partida < '2030-01-11';

-- Busca por parte do texto
SELECT nome FROM passageiro WHERE nome LIKE '%lima%';

-- Paginação
SELECT numero FROM voo ORDER BY partida LIMIT 2 OFFSET 2;

-- ---------------------------------------------------------------
-- 4. Juntando tabelas
-- ---------------------------------------------------------------

-- INNER JOIN: a tabela aeroporto entra duas vezes, uma para cada ponta do voo
SELECT v.numero, c.nome AS companhia, o.cidade AS saindo_de, d.cidade AS chegando_em
FROM voo v
INNER JOIN companhia c ON c.id = v.companhia_id
INNER JOIN aeroporto o ON o.codigo = v.origem
INNER JOIN aeroporto d ON d.codigo = v.destino
ORDER BY v.partida;

-- LEFT JOIN: aparece até quem não tem par, aqui a companhia sem nenhum voo
SELECT c.nome, COUNT(v.id) AS total_voos
FROM companhia c
LEFT JOIN voo v ON v.companhia_id = c.id
GROUP BY c.id, c.nome
ORDER BY total_voos DESC, c.nome;

-- ---------------------------------------------------------------
-- 5. Agrupando
-- ---------------------------------------------------------------

-- WHERE filtra a linha antes de agrupar, HAVING filtra o grupo depois
SELECT v.numero, COUNT(*) AS passageiros, SUM(v.preco) AS total
FROM reserva r
INNER JOIN voo v ON v.id = r.voo_id
WHERE v.preco > 100
GROUP BY v.id, v.numero
HAVING COUNT(*) >= 2;

-- Subconsulta: voos mais caros que a média
SELECT numero, preco
FROM voo
WHERE preco > (SELECT AVG(preco) FROM voo)
ORDER BY preco;

-- ---------------------------------------------------------------
-- 6. Alterando e apagando
-- ---------------------------------------------------------------

-- UPDATE e DELETE sempre com WHERE, sem ele a tabela inteira é afetada
UPDATE voo SET preco = preco * 0.90 WHERE numero = 'BA404';
SELECT numero, preco FROM voo WHERE numero = 'BA404';

-- ---------------------------------------------------------------
-- 7. Transação
-- ---------------------------------------------------------------

-- Trocar o passageiro de voo são dois passos: ou valem os dois, ou nenhum
START TRANSACTION;
DELETE FROM reserva WHERE voo_id = 1 AND passageiro_id = 2;
INSERT INTO reserva (voo_id, passageiro_id, assento) VALUES (2, 2, '2D');
COMMIT;

-- Aqui a gente desiste no meio, e nada do que foi feito fica
START TRANSACTION;
DELETE FROM reserva;
ROLLBACK;
SELECT COUNT(*) AS reservas_depois_do_rollback FROM reserva;

-- ---------------------------------------------------------------
-- 8. Conferindo o índice
-- ---------------------------------------------------------------

EXPLAIN SELECT numero FROM voo WHERE origem = 'GRU' AND partida >= '2030-01-10';

-- Estes três são recusados pelo banco, tire o comentário para ver o erro:
-- INSERT INTO reserva (voo_id, passageiro_id, assento) VALUES (1, 3, '1A');  -- assento já vendido
-- UPDATE voo SET destino = origem WHERE id = 1;                             -- rota inválida
-- DELETE FROM companhia WHERE id = 1;                                       -- companhia com voos
