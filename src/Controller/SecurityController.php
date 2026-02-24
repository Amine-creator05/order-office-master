<?php

namespace App\Controller;

use App\Repository\AccountRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();

        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    #[Route(path: '/login/account', name: 'login_account')]
    public function account(AccountRepository $accountRepository): Response
    {
        $user = $this->getUser();
        $accounts = $accountRepository->findByUser($user);
        return $this->render('security/account.html.twig', [
            'accounts' => $accounts
        ]);
    }

    #[Route(path: '/login/account/set', name: 'login_account_set', methods: ['POST'])]
    public function setAccount(Request $request, SessionInterface $session)
    {
        $accountId = $request->request->get('account_id');
        $session->set('selected_account_id', $accountId);
        return $this->redirectToRoute('dashboard');
    }
}
