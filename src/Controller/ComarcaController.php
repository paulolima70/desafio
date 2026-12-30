<?php

namespace App\Controller;

use App\Entity\Comarca;
use App\Form\ComarcaType;
use App\Repository\ComarcaRepository;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/comarca')]
final class ComarcaController extends AbstractController
{
    #[Route(name: 'app_comarca_index', methods: ['GET'])]
    public function index(ComarcaRepository $comarcaRepository): Response
    {
        return $this->render('comarca/index.html.twig', [
            'comarcas' => $comarcaRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_comarca_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $comarca = new Comarca();
        $form = $this->createForm(ComarcaType::class, $comarca);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($comarca);
            $entityManager->flush();

            return $this->redirectToRoute('app_comarca_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('comarca/new.html.twig', [
            'comarca' => $comarca,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_comarca_show', methods: ['GET'])]
    public function show(Comarca $comarca): Response
    {
        return $this->render('comarca/show.html.twig', [
            'comarca' => $comarca,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_comarca_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Comarca $comarca, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ComarcaType::class, $comarca);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_comarca_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('comarca/edit.html.twig', [
            'comarca' => $comarca,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_comarca_delete', methods: ['POST'])]
    public function delete(Request $request, Comarca $comarca, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$comarca->getId(), $request->getPayload()->getString('_token'))) {
            try {
                $entityManager->remove($comarca);
                $entityManager->flush();
                $this->addFlash('success', 'Comarca excluída.');
            } catch (ForeignKeyConstraintViolationException) {
                $this->addFlash('danger', 'Não é possível excluir: esta comarca tem serventias ligadas a ela.');
            }
        }

        return $this->redirectToRoute('app_comarca_index', [], Response::HTTP_SEE_OTHER);
    }
}
