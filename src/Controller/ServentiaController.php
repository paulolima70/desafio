<?php

namespace App\Controller;

use App\Entity\Serventia;
use App\Form\ServentiaType;
use App\Repository\ServentiaRepository;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/serventia')]
final class ServentiaController extends AbstractController
{
    #[Route(name: 'app_serventia_index', methods: ['GET'])]
    public function index(ServentiaRepository $serventiaRepository): Response
    {
        return $this->render('serventia/index.html.twig', [
            'serventias' => $serventiaRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_serventia_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $serventium = new Serventia();
        $form = $this->createForm(ServentiaType::class, $serventium);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($serventium);
            $entityManager->flush();

            return $this->redirectToRoute('app_serventia_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('serventia/new.html.twig', [
            'serventium' => $serventium,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_serventia_show', methods: ['GET'])]
    public function show(Serventia $serventium): Response
    {
        return $this->render('serventia/show.html.twig', [
            'serventium' => $serventium,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_serventia_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Serventia $serventium, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ServentiaType::class, $serventium);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_serventia_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('serventia/edit.html.twig', [
            'serventium' => $serventium,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_serventia_delete', methods: ['POST'])]
    public function delete(Request $request, Serventia $serventium, EntityManagerInterface $entityManager): Response
    {
            try {
                $entityManager->remove($serventium);
                $entityManager->flush();
                $this->addFlash('success', 'Serventia excluída.');
            } catch (ForeignKeyConstraintViolationException) {
                $this->addFlash('danger', 'Não é possível excluir: esta sernemtia tem processos ligadas a ela.');
            }

        return $this->redirectToRoute('app_serventia_index', [], Response::HTTP_SEE_OTHER);
    }
}
