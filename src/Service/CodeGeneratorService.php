<?php

namespace App\Service;

use App\Repository\EntryBagRepository;
use App\Repository\ExitBagRepository;
use App\Repository\ExpeditionBagRepository;
use DateTime;

class CodeGeneratorService
{

    private $entryBagRepository;
    private $exitBagRepository;
    private $expeditionBagRepository;

    public function __construct(EntryBagRepository $entryBagRepository, ExitBagRepository $exitBagRepository, ExpeditionBagRepository $expeditionBagRepository)
    {
        $this->entryBagRepository = $entryBagRepository;
        $this->exitBagRepository = $exitBagRepository;
        $this->expeditionBagRepository = $expeditionBagRepository;
    }

    public function generateEntryBagLotCode(): string
    {
        $prefix = 'DEP';
        $datePart = (new DateTime())->format('dmY');
        $lastLotCode = $this->entryBagRepository->findLastLotCode();
        // Extract the numeric part of the last lotCode and increment it
        $sequence = 1; // Default if no last lotCode found
        if ($lastLotCode) {
            $lastSequence = substr($lastLotCode, -6); // Assuming the sequence is always the last 6 characters
            $sequence = intval($lastSequence) + 1;
        }
        $newLotCode = sprintf('%s%s%06d', $prefix, $datePart, $sequence);
        
        return $newLotCode;
    }

    public function generateExitBagLotCode(): string
    {
        $prefix = 'EU';
        $suffix = 'MA';
        $lastLotCode = $this->exitBagRepository->findLastLotCode();
        $sequence = 1;
        if ($lastLotCode) {
            $lastSequence = substr($lastLotCode, 2, 9);
            $sequence = intval($lastSequence) + 1;
        }
        $newLotCode = sprintf('%s%09d%s', $prefix, $sequence, $suffix);
        
        return $newLotCode;
    }    
    
    public function generateExpeditionBagLotCode(): string
    {
        $prefix = 'EXP';
        $datePart = (new DateTime())->format('Ymd');
        $lastLotCode = $this->expeditionBagRepository->findLastLotCode();
        $sequence = 1;
        if ($lastLotCode) {
            $lastSequence = substr($lastLotCode, 11);
            $sequence = intval($lastSequence) + 1;
        }
        $newLotCode = sprintf('%s%s%02d', $prefix, $datePart, $sequence);
        
        return $newLotCode;
    }
}
