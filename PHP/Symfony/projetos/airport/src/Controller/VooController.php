<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Voo;
use App\Form\VooType;
use App\Repository\VooRepository;
use App\Security\VooVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class VooController extends AbstractController
{
    #[Route('/', name: 'voo_lista', methods: ['GET'])]
    public function lista(
        VooRepository $voos,
        #[MapQueryParameter] string $busca = '',
        #[MapQueryParameter] int $pagina = 1,
    ): Response {
        $resultado = $voos->buscar(trim($busca), $pagina);

        return $this->render('voo/lista.html.twig', [
            'voos' => $resultado,
            'busca' => $busca,
            'pagina' => max(1, $pagina),
            'paginas' => max(1, (int) ceil(count($resultado) / VooRepository::POR_PAGINA)),
        ]);
    }

    #[Route('/voos/novo', name: 'voo_novo', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function novo(Request $request, EntityManagerInterface $em): Response
    {
        return $this->formulario(new Voo(), $request, $em, 'Novo voo', 'Voo cadastrado.');
    }

    #[Route('/voos/{id}', name: 'voo_ver', requirements: ['id' => Requirement::POSITIVE_INT], methods: ['GET'])]
    public function ver(Voo $voo): Response
    {
        return $this->render('voo/ver.html.twig', ['voo' => $voo]);
    }

    #[Route('/voos/{id}/editar', name: 'voo_editar', requirements: ['id' => Requirement::POSITIVE_INT], methods: ['GET', 'POST'])]
    #[IsGranted(VooVoter::ALTERAR, subject: 'voo')]
    public function editar(Voo $voo, Request $request, EntityManagerInterface $em): Response
    {
        return $this->formulario($voo, $request, $em, "Editar voo {$voo->numero}", 'Voo atualizado.');
    }

    // Apagar muda dados, então é POST com token, um GET poderia ser disparado por um link qualquer
    #[Route('/voos/{id}/apagar', name: 'voo_apagar', requirements: ['id' => Requirement::POSITIVE_INT], methods: ['POST'])]
    #[IsGranted(VooVoter::ALTERAR, subject: 'voo')]
    #[IsCsrfTokenValid('apagar-voo')]
    public function apagar(Voo $voo, EntityManagerInterface $em): Response
    {
        $em->remove($voo);
        $em->flush();
        $this->addFlash('sucesso', 'Voo apagado.');

        return $this->redirectToRoute('voo_lista', status: Response::HTTP_SEE_OTHER);
    }

    private function formulario(Voo $voo, Request $request, EntityManagerInterface $em, string $titulo, string $mensagem): Response
    {
        $form = $this->createForm(VooType::class, $voo)->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($voo);
            $em->flush();
            $this->addFlash('sucesso', $mensagem);

            // Redireciona para que atualizar a página não envie o formulário de novo
            return $this->redirectToRoute('voo_ver', ['id' => $voo->id], Response::HTTP_SEE_OTHER);
        }

        // Com o form na mão, o render responde 422 sozinho quando há erro de validação
        return $this->render('voo/formulario.html.twig', ['form' => $form, 'titulo' => $titulo]);
    }
}
