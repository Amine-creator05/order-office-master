<?php

namespace App\Service;

use PhpOffice\PhpWord\TemplateProcessor;
use App\Service\PdfService;

class DocxService
{
    private $docxTemplatesPath;
    private $outputPath;
    private $pdfService;
    

    public function __construct(string $docxTemplatesPath, string $outputPath, PdfService $pdfService)
    {
        $this->docxTemplatesPath = realpath($docxTemplatesPath);
        $this->outputPath = realpath($outputPath);
        $this->pdfService = $pdfService;
    }

    public function fillDocxWithVariables(string $template, array $variables, string $outputDoc, array $images, array $table, int $nbrCol): void
    {
        $template = $this->docxTemplatesPath . DIRECTORY_SEPARATOR . $template;
        $output = $this->outputPath . DIRECTORY_SEPARATOR . $outputDoc;

        if (!is_dir($this->outputPath)) {
            mkdir($this->outputPath, 0777, true);
        }

        $templateProcessor = new TemplateProcessor($template);

        foreach ($variables as $key => $value) {
            $utf8String = mb_convert_encoding($value, 'UTF-8', 'auto');
            $templateProcessor->setValue($key, $utf8String);
        }
        
        foreach ($images as $key => $value) {
            $templateProcessor->setImageValue('exitBagLotCodeBar', array('path' => $value, 'width' => 300, 'height' => 70, 'ratio' => false));
        }

        /*$exitBagsRows[] = [
            ["val" => $count], 
            ["img" => $exitBag->getLotCodeBarImg()], 
            ["val" => $exitBag->getDestination()->getRecipientName()], 
            ["val" => $exitBag->getDestination()->getCity()], 
            ["val" => $exitBag->getDestination()->getRecipientAddress()]
        ];*/

        if(!empty($table)) {
            $templateProcessor->cloneRow('cloneRow', count($table));
        
            // Dynamically fill in the data for each row and each column
            foreach ($table as $rowIndex => $row) {
                // Adjust index to be 1-based for PhpWord
                $adjustedRowIndex = $rowIndex + 1;
                for ($colIndex = 1; $colIndex <= $nbrCol; $colIndex++) {
                    $placeholder = "rowcol{$colIndex}#{$adjustedRowIndex}";
                    // Check if the column data exists for the current row to avoid undefined index errors
                    $value = $row[$colIndex - 1] ?? '';
                    $type = $value[0];
                    $content = $value[1];
                    if($type == "val") {
                        $templateProcessor->setValue($placeholder, $content);
                    } elseif ($type == "img") {
                        $templateProcessor->setImageValue($placeholder, array('path' => $content, 'width' => 200, 'height' => 60, 'ratio' => false));
                    }
                }
                $templateProcessor->setValue("cloneRow#$adjustedRowIndex", '');
            }
        }

        $templateProcessor->saveAs($output);

        //TODO Delete generated bar codes to clear memory
    }

    public function convertToPdf(string $fileName): string
    {
        $inputFilePath = $this->outputPath . DIRECTORY_SEPARATOR . $fileName . '.docx';
        $outputFile = $this->outputPath . DIRECTORY_SEPARATOR . $fileName . '.pdf';

        try {
            $this->pdfService->convertToPdf($inputFilePath);
        } catch (\Exception $e) {
            // TODO Handle error
            var_dump($e->getMessage());
        }

        //TODO delete the word file after the pdf generation to clear space

        return $outputFile;
    }
}
