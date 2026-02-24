<?php

namespace App\Entity;

use App\Repository\ExpeditionBagRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ExpeditionBagRepository::class)]
class ExpeditionBag
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $expeditionCode = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $expedition_document = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Account $account = null;

    #[ORM\OneToMany(mappedBy: 'expeditionBag', targetEntity: ExitBag::class)]
    private Collection $exitBags;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $expeditionDepositDocument = null;

    public function __construct()
    {
        $this->exitBags = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getExpeditionCode(): ?string
    {
        return $this->expeditionCode;
    }

    public function setExpeditionCode(string $expeditionCode): static
    {
        $this->expeditionCode = $expeditionCode;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getExpeditionDocument(): ?string
    {
        return $this->expedition_document;
    }

    public function setExpeditionDocument(?string $expedition_document): static
    {
        $this->expedition_document = $expedition_document;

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

    /**
     * @return Collection<int, ExitBag>
     */
    public function getExitBags(): Collection
    {
        return $this->exitBags;
    }

    public function addExitBag(ExitBag $exitBag): static
    {
        if (!$this->exitBags->contains($exitBag)) {
            $this->exitBags->add($exitBag);
            $exitBag->setExpeditionBag($this);
        }

        return $this;
    }

    public function removeExitBag(ExitBag $exitBag): static
    {
        if ($this->exitBags->removeElement($exitBag)) {
            // set the owning side to null (unless already changed)
            if ($exitBag->getExpeditionBag() === $this) {
                $exitBag->setExpeditionBag(null);
            }
        }

        return $this;
    }

    public function getExpeditionDepositDocument(): ?string
    {
        return $this->expeditionDepositDocument;
    }

    public function setExpeditionDepositDocument(?string $expeditionDepositDocument): static
    {
        $this->expeditionDepositDocument = $expeditionDepositDocument;

        return $this;
    }
}
