<?php

namespace App\Entity;

use App\Repository\CityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\Country as country;

#[ORM\Entity(repositoryClass: CityRepository::class)]
class City
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $cityName = null;

    #[ORM\Column(length: 255)]
    private ?string $cityPostalCode = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?country $country = null;

    #[ORM\OneToMany(mappedBy: 'city', targetEntity: PostalCode::class, orphanRemoval: true)]
    private Collection $postalCodes;

    public function __construct()
    {
        $this->postalCodes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCityName(): ?string
    {
        return $this->cityName;
    }

    public function setCityName(string $cityName): static
    {
        $this->cityName = $cityName;

        return $this;
    }

    public function getCityPostalCode(): ?string
    {
        return $this->cityPostalCode;
    }

    public function setCityPostalCode(string $cityPostalCode): static
    {
        $this->cityPostalCode = $cityPostalCode;

        return $this;
    }

    public function getCountry(): ?country
    {
        return $this->country;
    }

    public function setCountry(?country $country): static
    {
        $this->country = $country;

        return $this;
    }

    /**
     * @return Collection<int, PostalCode>
     */
    public function getPostalCodes(): Collection
    {
        return $this->postalCodes;
    }

    public function addPostalCode(PostalCode $postalCode): static
    {
        if (!$this->postalCodes->contains($postalCode)) {
            $this->postalCodes->add($postalCode);
            $postalCode->setCity($this);
        }

        return $this;
    }

    public function removePostalCode(PostalCode $postalCode): static
    {
        if ($this->postalCodes->removeElement($postalCode)) {
            // set the owning side to null (unless already changed)
            if ($postalCode->getCity() === $this) {
                $postalCode->setCity(null);
            }
        }

        return $this;
    }

    public function __toString()
    {
        return $this->cityName;
    }
}
