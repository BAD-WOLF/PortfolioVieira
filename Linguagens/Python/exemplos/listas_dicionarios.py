"""Exemplo prático de listas e dicionários.

Rodar: python3 listas_dicionarios.py
"""

from collections import Counter, defaultdict


def titulo(texto: str) -> None:
    print(f"\n--- {texto} ---")


# Listas: uma sequência que pode mudar
titulo("Listas")
destinos = ["Salvador", "Recife"]
destinos.append("Natal")          # no fim
destinos.insert(0, "Guarulhos")   # em uma posição
print(destinos)
print("Primeiro:", destinos[0], "| Último:", destinos[-1])

# Fatiamento: [início:fim], o fim não entra
print("Do segundo ao terceiro:", destinos[1:3])
print("De trás para frente:", destinos[::-1])

removido = destinos.pop()         # tira e devolve o último
print(f"Removido: {removido}, sobraram {len(destinos)}")


# Copiar x apontar para a mesma lista
titulo("Cópia e referência")
mesma = destinos
copia = destinos.copy()
mesma.append("Maceió")
print("Original:", destinos)      # mudou junto, porque "mesma" é a mesma lista
print("Cópia:   ", copia)


# List comprehension: montar uma lista a partir de outra
titulo("List comprehension")
precos = [450.0, 220.5, 480.0, 390.9]
com_desconto = [round(preco * 0.9, 2) for preco in precos]
baratos = [preco for preco in precos if preco < 400]
print("Com 10% de desconto:", com_desconto)
print("Abaixo de 400:", baratos)

# sorted devolve uma lista nova, .sort() altera a própria lista
print("Ordenados:", sorted(precos, reverse=True))


# Dicionários: busca pela chave
titulo("Dicionários")
voo = {"numero": "VT101", "destino": "Salvador", "preco": 450.0}
voo["portao"] = "B7"              # cria
voo["preco"] = 399.9              # altera

# voo["horario"] daria KeyError, o get devolve um valor padrão
print("Horário:", voo.get("horario", "a definir"))

for chave, valor in voo.items():
    print(f"{chave}: {valor}")

if "portao" in voo:               # o "in" procura nas chaves
    print("Portão definido")


# Juntando os dois: o formato mais comum, igual ao JSON de uma API
titulo("Lista de dicionários")
voos = [
    {"numero": "VT101", "companhia": "Vieira Air", "preco": 450.0},
    {"numero": "BA303", "companhia": "Bahia Linhas Aéreas", "preco": 480.0},
    {"numero": "VT202", "companhia": "Vieira Air", "preco": 220.5},
]

mais_barato = min(voos, key=lambda item: item["preco"])
print("Mais barato:", mais_barato["numero"])

# Agrupando: o defaultdict cria a lista na primeira vez que a chave aparece
por_companhia = defaultdict(list)
for item in voos:
    por_companhia[item["companhia"]].append(item["numero"])
print("Por companhia:", dict(por_companhia))

# Contando
print("Quantidade:", Counter(item["companhia"] for item in voos).most_common())

# Dict comprehension: um índice para achar pelo número sem percorrer a lista
indice = {item["numero"]: item for item in voos}
print("Preço do BA303:", indice["BA303"]["preco"])
