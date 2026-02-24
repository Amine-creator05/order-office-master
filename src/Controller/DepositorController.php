<?php

namespace App\Controller;

use App\Entity\Depositor;
use App\Form\DepositorType;
use App\Repository\DepositorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/depositor')]
class DepositorController extends AbstractController
{
    #[Route('/', name: 'app_depositor_index', methods: ['GET'])]
    public function index(DepositorRepository $depositorRepository): Response
    {
        return $this->render('depositor/index.html.twig', [
            'depositors' => $depositorRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_depositor_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $depositor = new Depositor();
        $form = $this->createForm(DepositorType::class, $depositor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($depositor);
            $entityManager->flush();

            return $this->redirectToRoute('app_depositor_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('depositor/new.html.twig', [
            'depositor' => $depositor,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_depositor_show', methods: ['GET'])]
    public function show(Depositor $depositor): Response
    {
        return $this->render('depositor/show.html.twig', [
            'depositor' => $depositor,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_depositor_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Depositor $depositor, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(DepositorType::class, $depositor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_depositor_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('depositor/edit.html.twig', [
            'depositor' => $depositor,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_depositor_delete', methods: ['POST'])]
    public function delete(Request $request, Depositor $depositor, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$depositor->getId(), $request->request->get('_token'))) {
            $entityManager->remove($depositor);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_depositor_index', [], Response::HTTP_SEE_OTHER);
    }
}
