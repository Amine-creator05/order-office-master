<?php

namespace App\Controller;

use App\Entity\EntryBag;
use App\Repository\EntryBagRepository;
use App\Repository\ParcelRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/entry/bag')]
class EntryBagController extends AbstractController
{
    #[Route('/', name: 'app_entry_bag_index', methods: ['GET'])]
    public function index(EntryBagRepository $entryBagRepository, SessionInterface $session): Response
    {
        $selectedAccountId = $session->get('selected_account_id');

        return $this->render('entry_bag/index.html.twig', [
            'entry_bags' => $entryBagRepository->findAllByAccount($selectedAccountId),
        ]);
    }

    #[Route('/{id}', name: 'app_entry_bag_show', methods: ['GET'])]
    public function show(EntryBag $entryBag, ParcelRepository $parcelRepository): Response
    {
        return $this->render('entry_bag/show.html.twig', [
            'entry_bag' => $entryBag,
            'parcels' => $parcelRepository->findParcelsByEntryBag($entryBag)
        ]);
    }
}
