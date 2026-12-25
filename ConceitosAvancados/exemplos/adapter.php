<?php

declare(strict_types=1);

// Exemplo prático de Adapter em PHP8.4
// Problema: o nosso sistema fala Celsius, e a biblioteca de fora só responde em Fahrenheit

// O que o nosso código espera
interface Clima
{
    public function celsius(string $cidade): float;
}

// Código de fora: não dá para alterar, e o formato não combina com o nosso
final class ServicoAmericano
{
    /** @return array{city: string, temp_f: float} */
    public function fetchWeather(string $city): array
    {
        return ['city' => $city, 'temp_f' => 86.0];
    }
}

// O adaptador: por fora parece um Clima, por dentro conversa com o serviço
final readonly class ServicoAmericanoAdapter implements Clima
{
    public function __construct(private ServicoAmericano $servico) {}

    public function celsius(string $cidade): float
    {
        $resposta = $this->servico->fetchWeather($cidade);

        return round(($resposta['temp_f'] - 32) * 5 / 9, 1);
    }
}

// Se um dia o serviço mudar, muda só o adaptador, esta função continua igual
function mostrarClima(Clima $clima, string $cidade): void
{
    echo "{$cidade}: {$clima->celsius($cidade)} °C" . PHP_EOL;
}

mostrarClima(new ServicoAmericanoAdapter(new ServicoAmericano()), 'Salvador');
