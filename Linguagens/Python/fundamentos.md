# 🐍 Python (Fundamentos)

Python é a linguagem de quem quer ler o código quase como se fosse texto  
Ótima para automação, scripts, dados e IA, e também roda back-end com Flask, Django ou FastAPI

---

## O que muda para quem vem do PHP

| Assunto             | PHP                     | Python                              |
|---------------------|-------------------------|-------------------------------------|
| Bloco de código     | `{ }`                   | indentação (4 espaços)              |
| Variável            | `$nome`                 | `nome`                              |
| Texto com variável  | `"Oi, $nome"`           | `f"Oi, {nome}"`                     |
| Nulo                | `null`                  | `None`                              |
| Lista               | `[1, 2]`                | `[1, 2]`                            |
| Chave e valor       | `['a' => 1]`            | `{"a": 1}`                          |
| Objeto atual        | `$this`                 | `self`, escrito no método           |
| Construtor          | `__construct`           | `__init__`                          |
| Dependências        | `composer`              | `pip` com ambiente virtual          |
| `"5" + 5`           | `10`                    | `TypeError`                         |

A última linha importa: Python é **dinâmico, mas fortemente tipado**, não converte texto em número sozinho

---

## Tipos principais

| Tipo    | Exemplo           | Dá pra alterar? | Quando usar                         |
|---------|-------------------|-----------------|-------------------------------------|
| `list`  | `[1, 2, 3]`       | sim             | sequência que muda                  |
| `tuple` | `(1, 2)`          | não             | conjunto fixo, como uma coordenada  |
| `dict`  | `{"nome": "Ana"}` | sim             | buscar pela chave                   |
| `set`   | `{1, 2}`          | sim             | sem repetição                       |
| `str`   | `"texto"`         | não             | texto                               |

---

## Funções

```python
def media(*notas: float, casas: int = 2) -> float:
    if not notas:
        raise ValueError("Informe ao menos uma nota")
    return round(sum(notas) / len(notas), casas)

media(7, 8.5, 9)           # 8.17
media(7, 8.5, 9, casas=1)  # 8.2
```

As anotações de tipo **não são verificadas** quando o programa roda, elas ajudam quem lê, a IDE e ferramentas como o `mypy`

### A pegadinha do valor padrão

```python
def adicionar(item, lista=[]):   # errado: a MESMA lista é usada em toda chamada
    lista.append(item)
    return lista

def adicionar(item, lista=None): # certo
    lista = [] if lista is None else lista
    lista.append(item)
    return lista
```

---

## Erros

```python
try:
    numero = int(input("Número: "))
except ValueError:
    print("Isso não é um número")
else:
    print("Só entra aqui se deu certo")
finally:
    print("Entra sempre")
```

Capture o erro que você espera, `except:` sozinho esconde até erro de digitação no código

---

## Recursos que são liberados sozinhos

```python
with open("voos.txt", encoding="utf-8") as arquivo:
    for linha in arquivo:
        print(linha.strip())
# aqui o arquivo já está fechado, mesmo se der erro no meio
```

---

## Ambiente virtual

Cada projeto com as suas dependências, sem misturar com o sistema

```bash
python3 -m venv .venv
source .venv/bin/activate          # no fish: source .venv/bin/activate.fish
pip install requests
pip freeze > requirements.txt
```

---

## Executar x importar

```python
if __name__ == "__main__":
    main()
```

Esse bloco só roda quando o arquivo é executado direto, se ele for importado (por um teste, por exemplo) não acontece nada

---

## Continua em

- [Listas e dicionários](exemplos/listas_dicionarios.py)
- [Projeto: calculadora orientada a objetos](projetos/calculadora_oop.py)
