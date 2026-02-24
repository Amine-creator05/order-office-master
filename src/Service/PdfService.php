<?php

namespace App\Service;

use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class PdfService
{
    private $outputPath;

    public function __construct(string $outputPath)
    {
        $this->outputPath = realpath($outputPath);
    }

    public function convertToPdf(string $inputFilePath): void
    {
        $command = [
            'libreoffice',
            '--headless',
            '--convert-to',
            'pdf',
            '--outdir',
            $this->outputPath,
            $inputFilePath,
        ];

        $process = new Process($command);
        $process->run();

        // Executes after the command finishes
        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }
    }
}
