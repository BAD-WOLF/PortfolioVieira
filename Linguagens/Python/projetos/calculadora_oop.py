"""Calculadora orientada a objetos.

É a evolução da calculadora procedural em PHP: lá cada operação nova pedia mais
um "case" no switch, aqui a operação é um objeto e a calculadora não muda.

Rodar:  python3 calculadora_oop.py
Testar: python3 -m unittest test_calculadora_oop.py
"""

from __future__ import annotations

from abc import ABC, abstractmethod


class ErroDeCalculo(Exception):
    """Conta que não pode ser feita, com uma mensagem para o usuário."""


class Operacao(ABC):
    """O contrato que toda operação segue."""

    nome: str
    simbolo: str

    @abstractmethod
    def calcular(self, a: float, b: float) -> float:
        """Aplica a operação aos dois números."""


class Soma(Operacao):
    nome = "Soma"
    simbolo = "+"

    def calcular(self, a: float, b: float) -> float:
        return a + b


class Subtracao(Operacao):
    nome = "Subtração"
    simbolo = "-"

    def calcular(self, a: float, b: float) -> float:
        return a - b


class Multiplicacao(Operacao):
    nome = "Multiplicação"
    simbolo = "*"

    def calcular(self, a: float, b: float) -> float:
        return a * b


class Divisao(Operacao):
    nome = "Divisão"
    simbolo = "/"

    def calcular(self, a: float, b: float) -> float:
        if b == 0:
            raise ErroDeCalculo("Divisão por zero!")
        return a / b


class Calculadora:
    """Conhece as operações que recebeu e guarda o histórico das contas."""

    def __init__(self, operacoes: list[Operacao]) -> None:
        self._operacoes = {operacao.simbolo: operacao for operacao in operacoes}
        self._historico: list[str] = []

    @property
    def operacoes(self) -> tuple[Operacao, ...]:
        return tuple(self._operacoes.values())

    @property
    def historico(self) -> tuple[str, ...]:
        # Uma tupla, para ninguém alterar o histórico por fora
        return tuple(self._historico)

    def calcular(self, a: float, simbolo: str, b: float) -> float:
        operacao = self._operacoes.get(simbolo)
        if operacao is None:
            raise ErroDeCalculo(f"Operação desconhecida: {simbolo!r}")

        resultado = operacao.calcular(a, b)
        self._historico.append(f"{a:g} {simbolo} {b:g} = {resultado:g}")
        return resultado


def ler_numero(mensagem: str) -> float:
    while True:
        try:
            # Aceita vírgula, que é como a gente escreve
            return float(input(mensagem).replace(",", "."))
        except ValueError:
            print("Isso não é um número, tente de novo")


def main() -> None:
    calculadora = Calculadora([Soma(), Subtracao(), Multiplicacao(), Divisao()])

    while True:
        print("\nOperações:")
        for operacao in calculadora.operacoes:
            print(f"  {operacao.simbolo}  {operacao.nome}")
        print("  h  Histórico")
        print("  s  Sair")

        escolha = input("Escolha: ").strip().lower()
        if escolha == "s":
            break
        if escolha == "h":
            print("\n".join(calculadora.historico) or "Nenhuma conta ainda")
            continue

        a = ler_numero("Primeiro número: ")
        b = ler_numero("Segundo número: ")
        try:
            print(f"Resultado: {calculadora.calcular(a, escolha, b):g}")
        except ErroDeCalculo as erro:
            print(f"Erro: {erro}")


if __name__ == "__main__":
    try:
        main()
    except (EOFError, KeyboardInterrupt):
        print("\nSaindo da calculadora...")
