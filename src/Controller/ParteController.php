<?php

namespace App\Controller;

use App\Entity\Parte;
use App\Form\ParteType;
use App\Repository\ParteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/parte')]
final class ParteController extends AbstractController
{
    #[Route(name: 'app_parte_index', methods: ['GET'])]
    public function index(ParteRepository $parteRepository): Response
    {
        return $this->render('parte/index.html.twig', [
            'partes' => $parteRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_parte_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $parte = new Parte();
        $form = $this->createForm(ParteType::class, $parte);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($parte);
            $entityManager->flush();

            return $this->redirectToRoute('app_parte_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('parte/new.html.twig', [
            'parte' => $parte,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_parte_show', methods: ['GET'])]
    public function show(Parte $parte): Response
    {
        return $this->render('parte/show.html.twig', [
            'parte' => $parte,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_parte_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Parte $parte, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ParteType::class, $parte);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_parte_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('parte/edit.html.twig', [
            'parte' => $parte,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_parte_delete', methods: ['POST'])]
    public function delete(Request $request, Parte $parte, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$parte->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($parte);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_parte_index', [], Response::HTTP_SEE_OTHER);
    }
}
