<?php

namespace App\Controller;

use App\Entity\Agente;
use App\Form\AgenteType;
use App\Repository\AgenteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[IsGranted('ROLE_USER')]
#[Route('/agente')]
final class AgenteController extends AbstractController
{
    #[Route(name: 'app_agente_index', methods: ['GET', 'POST'])]
    public function index(Request $request, AgenteRepository $agenteRepository, EntityManagerInterface $entityManager): Response
    {
        $agente = new Agente();
        $form = $this->createForm(AgenteType::class, $agente);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $agente->setUsuarioCreador($this->getUser());
            $agente->setCreadoEl(new \DateTimeImmutable());

            $entityManager->persist($agente);
            $entityManager->flush();

            return $this->redirectToRoute('app_agente_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('agente/index.html.twig', [
            'agentes' => $agenteRepository->findBy([], ['id' => 'DESC']),
            'form' => $form,
        ]);
    }


    #[Route('/new', name: 'app_agente_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $agente = new Agente();
        $form = $this->createForm(AgenteType::class, $agente);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $agente->setUsuarioCreador($this->getUser());
            $agente->setCreadoEl(new \DateTimeImmutable());
            $entityManager->persist($agente);
            $entityManager->flush();

            return $this->redirectToRoute('app_agente_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('agente/new.html.twig', [
            'agente' => $agente,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_agente_show', methods: ['GET'])]
    public function show(Agente $agente): Response
    {
        return $this->render('agente/show.html.twig', [
            'agente' => $agente,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_agente_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Agente $agente, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AgenteType::class, $agente);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_agente_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('agente/edit.html.twig', [
            'agente' => $agente,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_agente_delete', methods: ['POST'])]
    public function delete(Request $request, Agente $agente, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$agente->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($agente);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_agente_index', [], Response::HTTP_SEE_OTHER);
    }
}

