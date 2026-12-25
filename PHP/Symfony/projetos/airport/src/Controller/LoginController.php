<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

final class LoginController extends AbstractController
{
    // Só mostra a tela, quem confere a senha é o form_login do security.yaml
    #[Route('/login', name: 'login', methods: ['GET', 'POST'])]
    public function login(AuthenticationUtils $autenticacao): Response
    {
        if ($this->getUser() !== null) {
            return $this->redirectToRoute('voo_lista');
        }

        return $this->render('login/index.html.twig', [
            'erro' => $autenticacao->getLastAuthenticationError(),
            'ultimo_email' => $autenticacao->getLastUsername(),
        ]);
    }

    #[Route('/logout', name: 'logout', methods: ['GET'])]
    public function logout(): never
    {
        throw new \LogicException('O firewall responde por esta rota antes de chegar aqui.');
    }
}
