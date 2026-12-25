<?php

declare(strict_types=1);

namespace App\Enum;

enum SituacaoVoo: string
{
    case Previsto = 'previsto';
    case Embarcando = 'embarcando';
    case Decolou = 'decolou';
    case Cancelado = 'cancelado';

    public function rotulo(): string
    {
        return match ($this) {
            self::Previsto => 'Previsto',
            self::Embarcando => 'Embarque imediato',
            self::Decolou => 'Decolou',
            self::Cancelado => 'Cancelado',
        };
    }

    // Depois de decolar ou ser cancelado o voo virou histórico
    public function encerrado(): bool
    {
        return $this === self::Decolou || $this === self::Cancelado;
    }
}
