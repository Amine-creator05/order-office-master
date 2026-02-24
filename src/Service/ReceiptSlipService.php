<?php

namespace App\Service;

use App\Entity\EntryBag;
use App\Service\DocxService;
use DateTime;
use App\Repository\ParcelRepository;

class ReceiptSlipService
{

    private $docxService;    
    private $parcelRepository;    

    public function __construct(DocxService $docxService, ParcelRepository $parcelRepository)
    {
        $this->docxService = $docxService;
        $this->parcelRepository = $parcelRepository;
    }

    public function createDocument(EntryBag $entryBag): string
    {
        $template = 'receipt_slip.docx';
        $codes = '';
        $parcels = $this->parcelRepository->findParcelsByEntryBag($entryBag);
        foreach ($parcels as $parcel) {
            $codes .= $parcel->getParcelBarCode() . '   ';
        }

        $variables = [
            'codeLot' => $entryBag->getLotCode(), 
            'nbrArrive' => $entryBag->getLotNumber(),
            'dateReception' => $entryBag->getReceiptDate()->format('d-m-Y H:m:s'),
            'account' => $entryBag->getAccount(),
            'expediteur' => $entryBag->getSendor(),
            'deposant' => $entryBag->getDepositor(),
            'valeur' => $entryBag->isValue() ? 'Oui' : 'Non',
            'nbrSacs' => count($parcels),
            'codes' => $codes,
        ];
        $outputFileName = 'receipt_slip_bag_' . $entryBag->getLotCode() . '_'. (new DateTime())->format('dmYHis');
        $outputDoc = $outputFileName . '.docx';

        $this->docxService->fillDocxWithVariables($template, $variables, $outputDoc, [], [], 0);
        $outputFilePath = $this->docxService->convertToPdf($outputFileName);
        $isPdfGenerated = file_exists($outputFilePath);

        if (!$isPdfGenerated) {
            //TODO handle exception
            var_dump('pdf file not generated');
        }

        return $outputFileName . '.pdf';
    }
}
