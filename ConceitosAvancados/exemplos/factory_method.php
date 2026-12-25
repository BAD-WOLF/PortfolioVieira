<?php

declare(strict_types=1);

// Exemplo prático de Factory Method em PHP8.4
// Problema: quem envia o aviso não deveria conhecer cada tipo de canal que existe

interface Canal
{
    public function enviar(string $mensagem): string;
}

final class Email implements Canal
{
    public function enviar(string $mensagem): string
    {
        return "E-mail: {$mensagem}";
    }
}

final class Whatsapp implements Canal
{
    public function enviar(string $mensagem): string
    {
        return "WhatsApp: {$mensagem}";
    }
}

// Quem cria: o fluxo fica aqui e só a criação do canal muda nas filhas
abstract class Notificador
{
    // Este é o Factory Method
    abstract protected function criarCanal(): Canal;

    public function avisar(string $mensagem): string
    {
        return $this->criarCanal()->enviar(mb_strtoupper($mensagem));
    }
}

final class NotificadorPorEmail extends Notificador
{
    protected function criarCanal(): Canal
    {
        return new Email();
    }
}

final class NotificadorPorWhatsapp extends Notificador
{
    protected function criarCanal(): Canal
    {
        return new Whatsapp();
    }
}

// Esta função não sabe qual canal está sendo usado, e nem precisa
function embarqueImediato(Notificador $notificador): void
{
    echo $notificador->avisar('embarque imediato no portão B7') . PHP_EOL;
}

embarqueImediato(new NotificadorPorEmail());
embarqueImediato(new NotificadorPorWhatsapp());
