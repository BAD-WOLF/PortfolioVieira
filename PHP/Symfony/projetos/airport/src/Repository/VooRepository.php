<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Voo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Voo> */
class VooRepository extends ServiceEntityRepository
{
    public const int POR_PAGINA = 10;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Voo::class);
    }

    /** @return Paginator<Voo> */
    public function buscar(string $texto = '', int $pagina = 1): Paginator
    {
        $consulta = $this->createQueryBuilder('v')
            ->orderBy('v.partida', 'ASC')
            ->addOrderBy('v.id', 'ASC')
            ->setFirstResult((max(1, $pagina) - 1) * self::POR_PAGINA)
            ->setMaxResults(self::POR_PAGINA);

        if ($texto !== '') {
            // O valor vai como parâmetro, nunca dentro da consulta.
            // O strtr faz % e _ digitados valerem como texto, e não como coringa
            $consulta
                ->andWhere("v.numero LIKE :texto ESCAPE '!' OR v.origem LIKE :texto ESCAPE '!' OR v.destino LIKE :texto ESCAPE '!'")
                ->setParameter('texto', '%' . strtr($texto, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%');
        }

        return new Paginator($consulta, fetchJoinCollection: false);
    }
}
