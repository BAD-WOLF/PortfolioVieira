<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\SituacaoVoo;
use App\Repository\VooRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

// As propriedades aceitam null porque o formulário preenche o objeto antes de validar.
// Quem garante que um voo incompleto não é salvo são as validações e o NOT NULL do banco.
#[ORM\Entity(repositoryClass: VooRepository::class)]
#[ORM\Table(name: 'voo')]
#[ORM\UniqueConstraint(name: 'uk_voo_partida', columns: ['numero', 'partida'])]
#[ORM\Index(name: 'ix_voo_partida', columns: ['partida'])]
#[UniqueEntity(fields: ['numero', 'partida'], message: 'Já existe um voo com esse número nesse horário.')]
class Voo
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public private(set) ?int $id = null;

    // Property Hook do PHP 8.4: "vt101 " e "VT101" são o mesmo voo
    #[ORM\Column(length: 6)]
    #[Assert\NotBlank]
    #[Assert\Regex('/^[A-Z]{2}\d{3,4}$/', message: 'Use duas letras e de 3 a 4 números, como VT101.')]
    public ?string $numero = null {
        set(?string $valor) => $valor === null ? null : strtoupper(trim($valor));
    }

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 80)]
    public ?string $origem = null;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 80)]
    #[Assert\NotEqualTo(propertyPath: 'origem', message: 'O destino precisa ser diferente da origem.')]
    public ?string $destino = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    #[Assert\NotNull]
    public ?\DateTimeImmutable $partida = null;

    #[ORM\Column(length: 20, enumType: SituacaoVoo::class)]
    #[Assert\NotNull]
    public ?SituacaoVoo $situacao = SituacaoVoo::Previsto;
}
