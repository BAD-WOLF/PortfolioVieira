<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\UsuarioRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UsuarioRepository::class)]
#[ORM\Table(name: 'usuario')]
#[ORM\UniqueConstraint(name: 'uk_usuario_email', columns: ['email'])]
class Usuario implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public private(set) ?int $id = null;

    // Sempre o hash, nunca a senha
    #[ORM\Column]
    public string $senha = '';

    /** @param list<string> $papeis */
    public function __construct(
        #[ORM\Column(length: 180)]
        public private(set) string $email,

        #[ORM\Column]
        public private(set) array $papeis = [],
    ) {}

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function getRoles(): array
    {
        return array_values(array_unique([...$this->papeis, 'ROLE_USER']));
    }

    public function getPassword(): string
    {
        return $this->senha;
    }

    #[\Deprecated('Exigido pela interface até o Symfony 8, aqui não há nada para apagar')]
    public function eraseCredentials(): void {}
}
