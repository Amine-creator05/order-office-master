<?php
namespace App\Controller;

use App\Entity\Account;
use App\Entity\ExpeditionBag;
use App\Repository\ConfigRepository;
use App\Repository\ExitBagRepository;
use App\Repository\ExpeditionBagRepository;
use App\Service\CodeGeneratorService;
use App\Service\ExpeditionLabelService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Serializer\SerializerInterface;

class ExpeditionController extends AbstractController
{

    #[Route('/expedition', name: 'expedition')]
    public function expedition(SessionInterface $session, ConfigRepository $configRepository, ExitBagRepository $exitBagRepository): Response
    {
        $selectedAccountId = $session->get('selected_account_id');
        $config = $configRepository->findOneByAccount($selectedAccountId);
        $numberOfExitBagsToExpediate = $exitBagRepository->nbrExitBagsToExpediate();
        return $this->render('expedition/main.html.twig', [
            'maxExpeditionNbrBags' => $config->getMaxExpeditionNbrBags(),
            'numberOfExitBagsToExpediate' => $numberOfExitBagsToExpediate,
        ]);
    }

    #[Route('/verify-code-for-expedition', name: 'verify_code_for_expedition', methods: ['POST'])]
    public function verifyCodeForExpedition(Request $request, ExitBagRepository $exitBagRepository, SerializerInterface $serializer): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $exitBagCode = $data['exitBagCode'] ?? '';
        $exitBag = $exitBagRepository->findByCodeAndNotAlreadyExpediated($exitBagCode);
        if (!$exitBag) {
            return new JsonResponse(['error' => 'Exit bag not found'], JsonResponse::HTTP_OK);
        }
        $context = [
            'groups' => ['exit_bag_table'],
            'callbacks' => [
                'createdAt' => function ($dateTime) {
                    return $dateTime instanceof \DateTimeInterface ? $dateTime->format('d-m-Y H:i:s') : '';
                },
            ],
        ];
        $exitBagJson = $serializer->serialize($exitBag, 'json', $context);
        
        return new JsonResponse($exitBagJson, JsonResponse::HTTP_OK, [], true);
    }

    #[Route('/create-expedition-bag', name: 'create_expedition_bag', methods: ['POST'])]
    public function createExpeditionBag(Request $request, EntityManagerInterface $entityManager, CodeGeneratorService $codeGeneratorService, ExitBagRepository $exitBagRepository, ExpeditionLabelService $expeditionLabelService, SessionInterface $session) {
        $selectedAccountId = $session->get('selected_account_id');
        $account = $entityManager->getRepository(Account::class)->find($selectedAccountId);

        $data = json_decode($request->getContent(), true);

        $expeditionBag = new ExpeditionBag();
        $expeditionBag->setExpeditionCode($codeGeneratorService->generateExpeditionBagLotCode());
        $expeditionBag->setAccount($account);
        $expeditionBag->setCreatedAt(new \DateTime());
        $entityManager->persist($expeditionBag);
        $entityManager->flush();

        foreach ($data['exitBags'] as $exitBagData) {
            $exitBag = $exitBagRepository->findExitBagByCode($exitBagData['exitBagBarCode']);
            $exitBag->setExpeditionBag($expeditionBag);
            $entityManager->persist($exitBag);
            $entityManager->flush();
        }

        $outputfileName = $expeditionLabelService->createExpeditionSlip($expeditionBag);
        $outputDepositfileName = $expeditionLabelService->createDocumentDeposit($expeditionBag);
        $expeditionBag->setExpeditionDocument($outputfileName);
        $expeditionBag->setExpeditionDepositDocument($outputDepositfileName);
        $entityManager->persist($expeditionBag);
        $entityManager->flush();

        return new JsonResponse(['success' => true, 'expeditionBagId' => $expeditionBag->getId()]);
    }

    #[Route('/expedition/bag/{id}', name: 'app_expedition_bag_show', methods: ['GET'])]
    public function showExpedition(ExpeditionBag $expeditionBag, ExitBagRepository $exitBagRepository): Response
    {
        return $this->render('expedition_bag/show.html.twig', [
            'expedition_bag' => $expeditionBag,
            'exitBags' => $exitBagRepository->findExitBagByExpeditionBag($expeditionBag)
        ]);
    }

    #[Route('/expedition/bag/', name: 'app_expedition_bag_index', methods: ['GET'])]
    public function indexExpedition(ExpeditionBagRepository $expeditionBagRepository, SessionInterface $session): Response
    {
        $selectedAccountId = $session->get('selected_account_id');

        return $this->render('expedition_bag/index.html.twig', [
            'expedition_bags' => $expeditionBagRepository->findAllByAccount($selectedAccountId),
        ]);
    }
    
}