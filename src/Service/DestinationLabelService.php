<?php

namespace App\Service;

use App\Entity\ExitBag;
use App\Entity\Recipient;
use App\Service\DocxService;
use DateTime;
use App\Repository\ParcelRepository;
use Doctrine\ORM\EntityManagerInterface;

class DestinationLabelService
{

    private $docxService;    
    private $parcelRepository;
    private $barcodeService;
    private $entityManager;

    public function __construct(DocxService $docxService, ParcelRepository $parcelRepository, BarcodeService $barcodeService, EntityManagerInterface $entityManager)
    {
        $this->docxService = $docxService;
        $this->parcelRepository = $parcelRepository;
        $this->barcodeService = $barcodeService;
        $this->entityManager = $entityManager;
    }

    public function createDocument(ExitBag $exitBag, Recipient $recipient): string
    {
        $template = 'exit_bag.docx';
        $codes = '';
        $parcels = $this->parcelRepository->findParcelsByExitBag($exitBag);
        foreach ($parcels as $parcel) {
            $codes .= $parcel->getParcelBarCode() . '   ';
        }

        $barcodePath = $this->barcodeService->generateBarCode($exitBag->getLotCode());
        $exitBag->setLotCodeBarImg($barcodePath);
        $this->entityManager->persist($exitBag);
        $this->entityManager->flush();

        $variables = [
            'nomDestination' => $recipient->getRecipientName(),
            'addressDestination' => $recipient->getRecipientAddress(),
            'codeDestination' => $recipient->getRecipientCode(),
            'cityDestination' => $recipient->getCity(),
            'phoneDestination' => $recipient->getRecipientPhoneNumber(),
            'exitBagDate' => $exitBag->getCreatedAt()->format('d-m-Y H:m:s'),
            'exitBagLotCode' => $exitBag->getLotCode(),
            'nbrSacs' => count($parcels),
            'codes' => $codes
        ];

        $images = [
            'exitBagLotCodeBar' => $barcodePath
        ];

        $outputFileName = 'exit_bag_' . $exitBag->getLotCode() . '_'. (new DateTime())->format('dmYHis');
        $outputDoc = $outputFileName . '.docx';

        $this->docxService->fillDocxWithVariables($template, $variables, $outputDoc, $images, [], 0);
        $outputFilePath = $this->docxService->convertToPdf($outputFileName);
        $isPdfGenerated = file_exists($outputFilePath);

        if (!$isPdfGenerated) {
            //TODO handle exception
            var_dump('pdf file not generated');
        }

        return $outputFileName . '.pdf';
    }
}
