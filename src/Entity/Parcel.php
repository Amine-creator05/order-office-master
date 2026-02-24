<?php

namespace App\Entity;

use App\Repository\ParcelRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ParcelRepository::class)]
class Parcel
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $parcelBarCode = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?EntryBag $entryBag = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?recipient $recipient = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $scanDate = null;

    #[ORM\ManyToOne(inversedBy: 'parcels')]
    private ?ExitBag $exitBag = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getParcelBarCode(): ?string
    {
        return $this->parcelBarCode;
    }

    public function setParcelBarCode(string $parcelBarCode): static
    {
        $this->parcelBarCode = $parcelBarCode;

        return $this;
    }

    public function getEntryBag(): ?EntryBag
    {
        return $this->entryBag;
    }

    public function setEntryBag(?EntryBag $entryBag): static
    {
        $this->entryBag = $entryBag;

        return $this;
    }

    public function getRecipient(): ?recipient
    {
        return $this->recipient;
    }

    public function setRecipient(?recipient $recipient): static
    {
        $this->recipient = $recipient;

        return $this;
    }

    public function getScanDate(): ?\DateTimeInterface
    {
        return $this->scanDate;
    }

    public function setScanDate(\DateTimeInterface $scanDate): static
    {
        $this->scanDate = $scanDate;

        return $this;
    }

    public function __toString()
    {
        return $this->parcelBarCode;
    }

    public function getExitBag(): ?ExitBag
    {
        return $this->exitBag;
    }

    public function setExitBag(?ExitBag $exitBag): static
    {
        $this->exitBag = $exitBag;

        return $this;
    }
}
