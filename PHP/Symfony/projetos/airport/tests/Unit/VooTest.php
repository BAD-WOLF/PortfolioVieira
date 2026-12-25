<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Entity\Voo;
use App\Enum\SituacaoVoo;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class VooTest extends TestCase
{
    public function testNumeroEhPadronizado(): void
    {
        $voo = new Voo();
        $voo->numero = ' vt101 ';

        self::assertSame('VT101', $voo->numero);
    }

    public function testVooNovoComecaPrevisto(): void
    {
        self::assertSame(SituacaoVoo::Previsto, new Voo()->situacao);
    }

    #[DataProvider('situacoes')]
    public function testSituacaoEncerrada(SituacaoVoo $situacao, bool $encerrado): void
    {
        self::assertSame($encerrado, $situacao->encerrado());
    }

    /** @return iterable<string, array{SituacaoVoo, bool}> */
    public static function situacoes(): iterable
    {
        yield 'previsto' => [SituacaoVoo::Previsto, false];
        yield 'embarcando' => [SituacaoVoo::Embarcando, false];
        yield 'decolou' => [SituacaoVoo::Decolou, true];
        yield 'cancelado' => [SituacaoVoo::Cancelado, true];
    }
}
