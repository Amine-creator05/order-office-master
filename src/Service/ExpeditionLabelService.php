<?php

namespace App\Service;

use App\Entity\ExpeditionBag;
use App\Service\DocxService;
use DateTime;
use App\Repository\ExitBagRepository;

class ExpeditionLabelService
{

    private $docxService;    
    private $exitBagRepository;

    public function __construct(DocxService $docxService, ExitBagRepository $exitBagRepository)
    {
        $this->docxService = $docxService;
        $this->exitBagRepository = $exitBagRepository;
    }

    public function createExpeditionSlip(ExpeditionBag $expeditionBag): string
    {
        $template = 'expedition_clip.docx';
        $exitBags = $this->exitBagRepository->findExitBagByExpeditionBag($expeditionBag);
        
        $exitBagsRows = [];  //table value format ["type" , "value"] where type can be val or img
        $count = 0;
        foreach ($exitBags as $exitBag) {
            $count += 1;
            $exitBagsRows[] = [
                ["val", $count],
                ["val", $exitBag->getLotCode()]
            ];
        }

        $variables = [
            'codeLot' => $expeditionBag->getExpeditionCode(),
            'account' => $expeditionBag->getAccount(),
            'dateExpedition' => $expeditionBag->getCreatedAt()->format('d-m-Y H:m:s'),
            'nbrSacs' => count($exitBags)
        ];
        

        $outputFileName = 'expedition_bag_slip_' . $expeditionBag->getExpeditionCode() . '_'. (new DateTime())->format('dmYHis');
        $outputDoc = $outputFileName . '.docx';

        $this->docxService->fillDocxWithVariables($template, $variables, $outputDoc, [], $exitBagsRows, 2);
        $outputFilePath = $this->docxService->convertToPdf($outputFileName);
        $isPdfGenerated = file_exists($outputFilePath);

        if (!$isPdfGenerated) {
            //TODO handle exception
            var_dump('pdf file not generated');
        }

        return $outputFileName . '.pdf';
    }    
    
    public function createDocumentDeposit(ExpeditionBag $expeditionBag): string
    {
        $template = 'expedition_deposit_clip.docx';
        $exitBags = $this->exitBagRepository->findExitBagByExpeditionBag($expeditionBag);
        
        $exitBagsRows = []; //table value format ["type" , "value"] where type can be val or img
        $count = 0;
        foreach ($exitBags as $exitBag) {
            $count += 1;
            $exitBagsRows[] = [
                ["val", $count], 
                ["img", $exitBag->getLotCodeBarImg()], 
                ["val", $exitBag->getDestination()->getRecipientName()], 
                ["val", $exitBag->getDestination()->getCity()], 
                ["val", $exitBag->getDestination()->getRecipientAddress()]
            ];
        }

        $variables = [
            'expeditionCode' => $expeditionBag->getExpeditionCode(),
            'expeditionDate' => $expeditionBag->getCreatedAt()->format('d-m-Y H:m:s')
        ];
        

        $outputFileName = 'expedition_deposit_clip_' . $expeditionBag->getExpeditionCode() . '_'. (new DateTime())->format('dmYHis');
        $outputDoc = $outputFileName . '.docx';

        $this->docxService->fillDocxWithVariables($template, $variables, $outputDoc, [], $exitBagsRows, 5);
        $outputFilePath = $this->docxService->convertToPdf($outputFileName);
        $isPdfGenerated = file_exists($outputFilePath);

        if (!$isPdfGenerated) {
            //TODO handle exception
            var_dump('pdf file not generated');
        }

        return $outputFileName . '.pdf';
    }
}
