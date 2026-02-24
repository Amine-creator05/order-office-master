<?php

namespace App\Entity;

use App\Repository\ExitBagRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ExitBagRepository::class)]
class ExitBag
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['exit_bag_table'])]
    private ?string $lotCode = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Groups(['exit_bag_table'])]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $destination_document = null;

    #[ORM\OneToMany(mappedBy: 'exitBag', targetEntity: Parcel::class)]
    private Collection $parcels;

    #[ORM\ManyToOne(inversedBy: 'exitBags')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Account $account = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['exit_bag_table'])]
    private ?Recipient $destination = null;

    #[ORM\ManyToOne(inversedBy: 'exitBags')]
    private ?ExpeditionBag $expeditionBag = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lotCodeBarImg = null;

    public function __construct()
    {
        $this->parcels = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLotCode(): ?string
    {
        return $this->lotCode;
    }

    public function setLotCode(string $lotCode): static
    {
        $this->lotCode = $lotCode;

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

    public function getDestinationDocument(): ?string
    {
        return $this->destination_document;
    }

    public function setDestinationDocument(?string $destination_document): static
    {
        $this->destination_document = $destination_document;

        return $this;
    }

    /**
     * @return Collection<int, Parcel>
     */
    public function getParcels(): Collection
    {
        return $this->parcels;
    }

    public function addParcel(Parcel $parcel): static
    {
        if (!$this->parcels->contains($parcel)) {
            $this->parcels->add($parcel);
            $parcel->setExitBag($this);
        }

        return $this;
    }

    public function removeParcel(Parcel $parcel): static
    {
        if ($this->parcels->removeElement($parcel)) {
            // set the owning side to null (unless already changed)
            if ($parcel->getExitBag() === $this) {
                $parcel->setExitBag(null);
            }
        }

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

    public function getDestination(): ?Recipient
    {
        return $this->destination;
    }

    public function setDestination(?Recipient $destination): static
    {
        $this->destination = $destination;

        return $this;
    }

    public function getExpeditionBag(): ?ExpeditionBag
    {
        return $this->expeditionBag;
    }

    public function setExpeditionBag(?ExpeditionBag $expeditionBag): static
    {
        $this->expeditionBag = $expeditionBag;

        return $this;
    }

    public function getLotCodeBarImg(): ?string
    {
        return $this->lotCodeBarImg;
    }

    public function setLotCodeBarImg(?string $lotCodeBarImg): static
    {
        $this->lotCodeBarImg = $lotCodeBarImg;

        return $this;
    }
}
