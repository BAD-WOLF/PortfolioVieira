<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Voo;
use App\Repository\VooRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class VooApiController
{
    #[Route('/api/voos', name: 'api_voo_lista', methods: ['GET'])]
    public function lista(
        VooRepository $voos,
        #[MapQueryParameter] string $busca = '',
        #[MapQueryParameter] int $pagina = 1,
    ): JsonResponse {
        $resultado = $voos->buscar(trim($busca), $pagina);

        return new JsonResponse([
            'total' => count($resultado),
            'pagina' => max(1, $pagina),
            // Campo por campo, assim uma coluna nova não aparece na API sem querer
            'voos' => array_map(static fn (Voo $voo): array => [
                'id' => $voo->id,
                'numero' => $voo->numero,
                'origem' => $voo->origem,
                'destino' => $voo->destino,
                // Horário local do aeroporto, por isso sai sem fuso
                'partida' => $voo->partida?->format('Y-m-d\TH:i'),
                'situacao' => $voo->situacao?->value,
            ], iterator_to_array($resultado, false)),
        ]);
    }
}
