<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\Voo;
use App\Enum\SituacaoVoo;
use App\Repository\VooRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand('app:voos:exemplo', 'Cadastra alguns voos de exemplo em um banco vazio')]
final readonly class CarregarVoosCommand
{
    public function __construct(private VooRepository $voos, private EntityManagerInterface $em) {}

    public function __invoke(SymfonyStyle $io): int
    {
        if ($this->voos->count() > 0) {
            $io->warning('Já existem voos cadastrados, nada foi alterado.');

            return Command::SUCCESS;
        }

        $exemplos = [
            ['AB123', 'Guarulhos', 'Salvador', 'today 08:00', SituacaoVoo::Decolou],
            ['CD456', 'Guarulhos', 'Rio de Janeiro', '+1 day 14:30', SituacaoVoo::Previsto],
            ['EF789', 'Salvador', 'Recife', '+1 day 16:00', SituacaoVoo::Embarcando],
            ['GH1011', 'Salvador', 'Guarulhos', '+2 days 09:15', SituacaoVoo::Previsto],
            ['IJ121', 'Recife', 'Natal', '+3 days 19:00', SituacaoVoo::Cancelado],
        ];
        foreach ($exemplos as [$numero, $origem, $destino, $partida, $situacao]) {
            $voo = new Voo();
            $voo->numero = $numero;
            $voo->origem = $origem;
            $voo->destino = $destino;
            $voo->partida = new \DateTimeImmutable($partida);
            $voo->situacao = $situacao;
            $this->em->persist($voo);
        }
        $this->em->flush();
        $io->success(count($exemplos) . ' voos cadastrados.');

        return Command::SUCCESS;
    }
}
