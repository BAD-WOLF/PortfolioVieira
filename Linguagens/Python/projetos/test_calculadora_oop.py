"""Testes da calculadora: python3 -m unittest test_calculadora_oop.py"""

import unittest

from calculadora_oop import (
    Calculadora,
    Divisao,
    ErroDeCalculo,
    Multiplicacao,
    Operacao,
    Soma,
    Subtracao,
)


class Potencia(Operacao):
    """Operação criada só no teste, para provar que a calculadora aceita novas."""

    nome = "Potência"
    simbolo = "^"

    def calcular(self, a: float, b: float) -> float:
        return a**b


class CalculadoraTest(unittest.TestCase):
    def setUp(self) -> None:
        self.calculadora = Calculadora([Soma(), Subtracao(), Multiplicacao(), Divisao()])

    def test_operacoes_basicas(self) -> None:
        casos = [(2, "+", 3, 5), (2, "-", 3, -1), (2, "*", 3, 6), (3, "/", 2, 1.5)]
        for a, simbolo, b, esperado in casos:
            with self.subTest(simbolo=simbolo):
                self.assertEqual(esperado, self.calculadora.calcular(a, simbolo, b))

    def test_divisao_por_zero(self) -> None:
        with self.assertRaises(ErroDeCalculo):
            self.calculadora.calcular(1, "/", 0)

    def test_operacao_desconhecida(self) -> None:
        with self.assertRaises(ErroDeCalculo):
            self.calculadora.calcular(1, "?", 1)

    def test_historico_guarda_so_o_que_deu_certo(self) -> None:
        self.calculadora.calcular(1, "+", 1)
        with self.assertRaises(ErroDeCalculo):
            self.calculadora.calcular(1, "/", 0)
        self.assertEqual(("1 + 1 = 2",), self.calculadora.historico)

    def test_aceita_operacao_nova_sem_mudar_a_calculadora(self) -> None:
        self.assertEqual(8, Calculadora([Potencia()]).calcular(2, "^", 3))


if __name__ == "__main__":
    unittest.main()
