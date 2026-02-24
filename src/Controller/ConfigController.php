<?php

namespace App\Controller;

use App\Repository\ConfigRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/config')]
class ConfigController extends AbstractController
{
    #[Route('/', name: 'config_index', methods: ['GET'])]
    public function index(SessionInterface $session, ConfigRepository $configRepository): Response
    {
        $selectedAccountId = $session->get('selected_account_id');
        $config = $configRepository->findOneByAccount($selectedAccountId);

        return $this->render('config/index.html.twig', [
            'config' => $config,
        ]);
    }
}
