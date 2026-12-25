<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\Usuario;
use App\Repository\UsuarioRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand('app:usuario:criar', 'Cria um usuário para entrar no sistema')]
final readonly class CriarUsuarioCommand
{
    public function __construct(
        private UsuarioRepository $usuarios,
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $hasher,
    ) {}

    public function __invoke(
        SymfonyStyle $io,
        #[Argument('E-mail usado no login')] string $email,
        #[Option('Dá permissão para cadastrar e alterar voos')] bool $admin = false,
    ): int {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $io->error('E-mail inválido.');

            return Command::INVALID;
        }
        if ($this->usuarios->findOneBy(['email' => $email]) !== null) {
            $io->error('Já existe um usuário com esse e-mail.');

            return Command::FAILURE;
        }

        // Perguntar em vez de receber como argumento evita a senha no histórico do terminal
        $senha = $io->askHidden('Senha (mínimo de 8 caracteres)', static function (?string $valor): string {
            if (mb_strlen($valor ?? '') < 8) {
                throw new \RuntimeException('A senha precisa de pelo menos 8 caracteres.');
            }

            return $valor;
        });

        $usuario = new Usuario($email, $admin ? ['ROLE_ADMIN'] : []);
        $usuario->senha = $this->hasher->hashPassword($usuario, $senha);
        $this->em->persist($usuario);
        $this->em->flush();
        $io->success("Usuário {$email} criado.");

        return Command::SUCCESS;
    }
}
