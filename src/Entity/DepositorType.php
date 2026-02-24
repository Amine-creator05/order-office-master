<?php

namespace App\Entity;

use App\Repository\DepositorTypeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DepositorTypeRepository::class)]
class DepositorType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $typeNameShort = null;

    #[ORM\Column(length: 255)]
    private ?string $typeNameFull = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTypeNameShort(): ?string
    {
        return $this->typeNameShort;
    }

    public function setTypeNameShort(string $typeNameShort): static
    {
        $this->typeNameShort = $typeNameShort;

        return $this;
    }

    public function getTypeNameFull(): ?string
    {
        return $this->typeNameFull;
    }

    public function setTypeNameFull(string $typeNameFull): static
    {
        $this->typeNameFull = $typeNameFull;

        return $this;
    }

    public function __toString()
    {
        return $this->typeNameFull;
    }
}
