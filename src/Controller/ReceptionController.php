<?php
namespace App\Controller;

use App\Entity\EntryBag;
use App\Entity\Parcel;
use App\Form\EntryBagType;
use App\Repository\ParcelRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Repository\RecipientRepository;
use App\Service\CodeGeneratorService;
use App\Service\ReceiptSlipService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class ReceptionController extends AbstractController
{

    #[Route('/reception', name: 'reception')]
    public function reception(Request $request, EntityManagerInterface $entityManager, RecipientRepository $recipientRepository, CodeGeneratorService $codeGeneratorService, ReceiptSlipService $receiptSlipService, ParcelRepository $parcelRepository, SessionInterface $session): Response
    {
        $selectedAccountId = $session->get('selected_account_id');
        $entryBag = new EntryBag();
        $form = $this->createForm(EntryBagType::class, $entryBag, [
            'selected_account_id' => $selectedAccountId,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            $entryBag->setLotCode($codeGeneratorService->generateEntryBagLotCode());
            $entityManager->persist($entryBag);
            $entityManager->flush();

            $parcelsData = json_decode($request->request->get('parcels'), true);
            foreach ($parcelsData as $parcelData) {
                $recipient = $recipientRepository->findOneBy(['recipientCode' => $parcelData['recipient']]); 
                $newParcel = new Parcel();
                $newParcel->setParcelBarCode($parcelData['parcelBarCode']);
                $newParcel->setScanDate(new \DateTime($parcelData['scanDate']));
                $newParcel->setRecipient($recipient);
                $newParcel->setEntryBag($entryBag);
                $entityManager->persist($newParcel);
                $entityManager->flush();
            }
            
            $outputfileName = $receiptSlipService->createDocument($entryBag);
            $entryBag->setReceiptDocument($outputfileName);
            $entityManager->persist($entryBag);
            $entityManager->flush();

            return $this->render('entry_bag/show.html.twig', [
                'entry_bag' => $entryBag,
                'parcels' => $parcelRepository->findParcelsByEntryBag($entryBag)
            ]);
        }

        return $this->render('reception/main.html.twig', [
            'entry_bag' => $entryBag,
            'form' => $form,
        ]);
    }

    #[Route('/verify-recipient', name: 'verify_recipient', methods: ['POST'])]
    public function verifyRecipient(Request $request, RecipientRepository $recipientRepository): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $recipientCode = $data['recipientCode'] ?? '';
        //TODO filter on the account also
        $recipient = $recipientRepository->findOneBy(['recipientCode' => $recipientCode]);

        return new JsonResponse([
            'exists' => !is_null($recipient)
        ]);
    }

    /**
     * @Route("/pdf/view/{filename}", name="pdf_view")
     */
    #[Route('/pdf/view/{filename}', name: 'pdf_view', methods: ['GET'])]
    public function viewPdf(string $filename): BinaryFileResponse
    {
        $pdfPath = $this->getParameter('output_path') . DIRECTORY_SEPARATOR . $filename;

        $response = new BinaryFileResponse($pdfPath);
        $response->setContentDisposition(
            ResponseHeaderBag::DISPOSITION_INLINE,
            $filename
        );
        return $response;
    }

}