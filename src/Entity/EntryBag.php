<?php

namespace App\Entity;

use App\Repository\EntryBagRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EntryBagRepository::class)]
class EntryBag
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Depositor $depositor = null;

    #[ORM\Column(length: 255)]
    private ?string $lotNumber = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $receiptDate = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Account $account = null;

    #[ORM\Column(nullable: true)]
    private ?bool $value = null;

    #[ORM\ManyToOne]
    private ?Depositor $sendor = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lotCode = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $receiptDocument = null;

    public function __construct()
    {
        
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDepositor(): ?Depositor
    {
        return $this->depositor;
    }

    public function setDepositor(?Depositor $depositor): static
    {
        $this->depositor = $depositor;

        return $this;
    }

    public function getLotNumber(): ?string
    {
        return $this->lotNumber;
    }

    public function setLotNumber(string $lotNumber): static
    {
        $this->lotNumber = $lotNumber;

        return $this;
    }

    public function getReceiptDate(): ?\DateTime
    {
        return $this->receiptDate;
    }

    public function setReceiptDate(\DateTime $receiptDate): static
    {
        $this->receiptDate = $receiptDate;

        return $this;
    }

    public function getAccount(): ?Account
    {
        return $this->account;
    }

    public function setAccount(?Account $account): static
    {
        $this->account = $account;

        return $this;
    }

    public function isValue(): ?bool
    {
        return $this->value;
    }

    public function setValue(?bool $value): static
    {
        $this->value = $value;

        return $this;
    }

    public function getSendor(): ?Depositor
    {
        return $this->sendor;
    }

    public function setSendor(?Depositor $sendor): static
    {
        $this->sendor = $sendor;

        return $this;
    }

    public function getLotCode(): ?string
    {
        return $this->lotCode;
    }

    public function setLotCode(?string $lotCode): static
    {
        $this->lotCode = $lotCode;

        return $this;
    }

    public function getReceiptDocument(): ?string
    {
        return $this->receiptDocument;
    }

    public function setReceiptDocument(?string $receiptDocument): static
    {
        $this->receiptDocument = $receiptDocument;

        return $this;
    }
}
