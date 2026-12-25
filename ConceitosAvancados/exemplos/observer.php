<?php

declare(strict_types=1);

// Exemplo prático de Observer em PHP8.4
// Problema: quando o portão muda, várias partes precisam saber, e o voo não deveria conhecer nenhuma delas

interface Observador
{
    public function portaoAlterado(Voo $voo): void;
}

final class Voo
{
    /** @var list<Observador> */
    private array $observadores = [];

    // O aviso sai do hook: não existe jeito de mudar o portão e esquecer de avisar
    public string $portao {
        set(string $novo) {
            $mudou = !isset($this->portao) || $this->portao !== $novo;
            $this->portao = $novo;
            if ($mudou) {
                foreach ($this->observadores as $observador) {
                    $observador->portaoAlterado($this);
                }
            }
        }
    }

    public function __construct(public readonly string $numero, string $portao)
    {
        $this->portao = $portao;
    }

    public function observar(Observador $observador): void
    {
        $this->observadores[] = $observador;
    }
}

final class Painel implements Observador
{
    public function portaoAlterado(Voo $voo): void
    {
        echo "[painel] {$voo->numero} agora no portão {$voo->portao}" . PHP_EOL;
    }
}

final readonly class Passageiro implements Observador
{
    public function __construct(private string $nome) {}

    public function portaoAlterado(Voo $voo): void
    {
        echo "[celular] {$this->nome}, vá para o portão {$voo->portao}" . PHP_EOL;
    }
}

$voo = new Voo('VT101', 'A1');
$voo->observar(new Painel());
$voo->observar(new Passageiro('Ana'));

$voo->portao = 'B7'; // os dois são avisados
$voo->portao = 'B7'; // nada mudou, ninguém é incomodado
