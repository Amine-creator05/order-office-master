<?php
namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard')]
    public function dashboard(): Response
    {
        $number = random_int(0, 100);

        /*return $this->render('dashboard/dashboard.html.twig', [
            'number' => $number,
        ]);*/

        return $this->render('base.html.twig', [
            'number' => $number,
        ]);
    }
}