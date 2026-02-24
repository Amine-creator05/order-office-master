<?php

namespace App\Controller;

use App\Entity\ExitBag;
use App\Repository\ExitBagRepository;
use App\Repository\ParcelRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/exit/bag')]
class ExitBagController extends AbstractController
{
    #[Route('/', name: 'app_exit_bag_index', methods: ['GET'])]
    public function index(ExitBagRepository $exitBagRepository, SessionInterface $session): Response
    {
        $selectedAccountId = $session->get('selected_account_id');

        return $this->render('exit_bag/index.html.twig', [
            'exit_bags' => $exitBagRepository->findAllByAccount($selectedAccountId),
        ]);
    }

    #[Route('/{id}', name: 'app_exit_bag_show', methods: ['GET'])]
    public function show(ExitBag $exitBag, ParcelRepository $parcelRepository): Response
    {
        return $this->render('exit_bag/show.html.twig', [
            'exit_bag' => $exitBag,
            'parcels' => $parcelRepository->findParcelsByExitBag($exitBag)
        ]);
    }
}
