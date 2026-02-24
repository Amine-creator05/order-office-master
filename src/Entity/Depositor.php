<?php

namespace App\Entity;

use App\Repository\DepositorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\City as city;
use App\Entity\PostalCode;

#[ORM\Entity(repositoryClass: DepositorRepository::class)]
class Depositor
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $depositorName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $depositorPhoneNumber = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $depositorEmail = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $depositorAddress = null;

    #[ORM\ManyToOne]
    private ?city $city = null;

    #[ORM\ManyToOne]
    private ?PostalCode $postalCode = null;

    #[ORM\Column(length: 255)]
    private ?string $depositorCode = null;

    #[ORM\ManyToMany(targetEntity: DepositorType::class)]
    private Collection $depositorType;

    public function __construct()
    {
        $this->depositorType = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDepositorName(): ?string
    {
        return $this->depositorName;
    }

    public function setDepositorName(string $depositorName): static
    {
        $this->depositorName = $depositorName;

        return $this;
    }

    public function getDepositorPhoneNumber(): ?string
    {
        return $this->depositorPhoneNumber;
    }

    public function setDepositorPhoneNumber(?string $depositorPhoneNumber): static
    {
        $this->depositorPhoneNumber = $depositorPhoneNumber;

        return $this;
    }

    public function getDepositorEmail(): ?string
    {
        return $this->depositorEmail;
    }

    public function setDepositorEmail(?string $depositorEmail): static
    {
        $this->depositorEmail = $depositorEmail;

        return $this;
    }

    public function getDepositorAddress(): ?string
    {
        return $this->depositorAddress;
    }

    public function setDepositorAddress(?string $depositorAddress): static
    {
        $this->depositorAddress = $depositorAddress;

        return $this;
    }

    public function getCity(): ?city
    {
        return $this->city;
    }

    public function setCity(?city $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getDepositorCode(): ?string
    {
        return $this->depositorCode;
    }

    public function setDepositorCode(string $depositorCode): static
    {
        $this->depositorCode = $depositorCode;

        return $this;
    }

    public function getPostalCode(): ?PostalCode
    {
        return $this->postalCode;
    }

    public function setPostalCode(?PostalCode $postalCode): static
    {
        $this->postalCode = $postalCode;

        return $this;
    }

    /**
     * @return Collection<int, DepositorType>
     */
    public function getDepositorType(): Collection
    {
        return $this->depositorType;
    }

    public function addDepositorType(DepositorType $depositorType): static
    {
        if (!$this->depositorType->contains($depositorType)) {
            $this->depositorType->add($depositorType);
        }

        return $this;
    }

    public function removeDepositorType(DepositorType $depositorType): static
    {
        $this->depositorType->removeElement($depositorType);

        return $this;
    }

    public function __toString()
    {
        return $this->depositorName;
    }
}
