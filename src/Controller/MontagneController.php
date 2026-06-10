<?php

namespace App\Controller;

use App\Entity\Montagne;
use App\Form\Montagne1Type;
use App\Repository\MontagneRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/montagne')]
final class MontagneController extends AbstractController
{
    #[Route(name: 'app_montagne_index', methods: ['GET'])]
    public function index(MontagneRepository $montagneRepository): Response
    {
        return $this->render('montagne/index.html.twig', [
            'montagnes' => $montagneRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_montagne_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $montagne = new Montagne();
        $form = $this->createForm(Montagne1Type::class, $montagne);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($montagne);
            $entityManager->flush();

            return $this->redirectToRoute('app_montagne_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('montagne/new.html.twig', [
            'montagne' => $montagne,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_montagne_show', methods: ['GET'])]
    public function show(Montagne $montagne): Response
    {
        return $this->render('montagne/show.html.twig', [
            'montagne' => $montagne,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_montagne_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Montagne $montagne, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(Montagne1Type::class, $montagne);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_montagne_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('montagne/edit.html.twig', [
            'montagne' => $montagne,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_montagne_delete', methods: ['POST'])]
    public function delete(Request $request, Montagne $montagne, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$montagne->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($montagne);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_montagne_index', [], Response::HTTP_SEE_OTHER);
    }
}
