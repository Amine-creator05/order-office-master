<?php
namespace App\Controller;

use App\Entity\Account;
use App\Entity\ExitBag;
use App\Repository\ParcelRepository;
use App\Repository\RecipientRepository;
use App\Service\CodeGeneratorService;
use App\Service\DestinationLabelService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class ProcessController extends AbstractController
{

    #[Route('/process', name: 'process')]
    public function process(): Response
    {
        return $this->render('process/main.html.twig');
    }


    #[Route('/search-destinations', name: 'search_destinations', methods: ['POST'])]
     public function searchDestinations(Request $request, SessionInterface $session, RecipientRepository $recipientRepository): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $searchTerm = $data['term'] ?? '';
        $selectedAccountId = $session->get('selected_account_id');

        $destinations = $recipientRepository->findAllByAccountAndTerm($selectedAccountId, $searchTerm);
        $data = [];
        foreach ($destinations as $destination) {
            $data[] = [
                'id' => $destination->getId(),
                'text' => $destination->getRecipientCode() . ' : ' . $destination->getRecipientName(),
            ];
        }

        return new JsonResponse($data);
    }

    #[Route('/get-parcels', name: 'get_parcels', methods: ['POST'])]
    public function getParcels(Request $request, ParcelRepository $parcelRepository): JsonResponse
    {

        $data = json_decode($request->getContent(), true);
        $code = $data['code'] ?? '';
        $destinationId = $data['destination'] ?? '';

        if($code) {
            $parcel = $parcelRepository->findParcelByCode($code);
            if(!$parcel) {
                return $this->json([
                    'errorMessage' => 'Aucune pièces en attente de traitement trouvé avec le code scanné'
                ]);
            } else {
                $destinationId = $parcel->getRecipient()->getId();
            }
        }
        
        $parcels = $parcelRepository->findByDestination($destinationId);

        if(empty($parcels)) {
            return $this->json([
                'errorMessage' => 'Aucun sac trouvé avec la déstination délectionner'
            ]);
        }
        
        $parcelsArray = array_map(function($parcel) {
            return [
                'parcelBarCode' => $parcel->getParcelBarCode(),
                'recipient' => $parcel->getRecipient()->getRecipientCode(),
                'scanDate' => $parcel->getScanDate()->format('Y-m-d H:i:s')
            ];
        }, $parcels);

        return $this->json([
            'errorMessage' => '',
            'parcels' => $parcelsArray,
        ]);
    }


    #[Route('/create-exit-bag', name: 'create_exit_bag', methods: ['POST'])]
    public function createExitBag(Request $request, EntityManagerInterface $entityManager, CodeGeneratorService $codeGeneratorService, ParcelRepository $parcelRepository, DestinationLabelService $destinationLabelService, SessionInterface $session) {
        $selectedAccountId = $session->get('selected_account_id');
        $account = $entityManager->getRepository(Account::class)->find($selectedAccountId);

        $data = json_decode($request->getContent(), true);

        $exitBag = new ExitBag();
        $exitBag->setLotCode($codeGeneratorService->generateExitBagLotCode());
        $exitBag->setCreatedAt(new \DateTime());
        $exitBag->setAccount($account);
        $entityManager->persist($exitBag);
        $entityManager->flush();

        foreach ($data['parcels'] as $parcelData) {
            $parcel = $parcelRepository->findParcelByCode($parcelData['parcelBarCode']);
            $parcel->setExitBag($exitBag);
            $entityManager->persist($parcel);
            $entityManager->flush();
        }

        $outputfileName = $destinationLabelService->createDocument($exitBag, $parcel->getRecipient());
        $exitBag->setDestinationDocument($outputfileName);
        $exitBag->setDestination($parcel->getRecipient());
        $entityManager->persist($exitBag);
        $entityManager->flush();

        return new JsonResponse(['success' => true, 'exitBagId' => $exitBag->getId()]);
    }
    
}