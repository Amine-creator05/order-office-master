<?php

namespace App\Entity;

use App\Repository\AccountRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\City;
use App\Entity\PostalCode;

#[ORM\Entity(repositoryClass: AccountRepository::class)]
class Account
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: false)]
    private ?string $accountName = null;

    #[ORM\OneToMany(mappedBy: 'account', targetEntity: Recipient::class)]
    private Collection $recipients;    
    
    #[ORM\OneToMany(mappedBy: 'accounts', targetEntity: User::class)]
    private Collection $users;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $accountAddress = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $accountPhoneNumber = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $accountEmail = null;

    #[ORM\ManyToOne]
    private ?City $city = null;

    #[ORM\ManyToOne]
    private ?PostalCode $postalCode = null;

    #[ORM\OneToMany(mappedBy: 'account', targetEntity: ExitBag::class, orphanRemoval: true)]
    private Collection $exitBags;

    #[ORM\OneToOne(mappedBy: 'account', cascade: ['persist', 'remove'])]
    private ?Config $config = null;

    public function __construct()
    {
        $this->recipients = new ArrayCollection();
        $this->users = new ArrayCollection();
        $this->exitBags = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAccountName(): ?string
    {
        return $this->accountName;
    }

    public function setAccountName(string $accountName): static
    {
        $this->accountName = $accountName;

        return $this;
    }

    /**
     * @return Collection<int, Recipient>
     */
    public function getRecipients(): Collection
    {
        return $this->recipients;
    }

    public function addRecipient(Recipient $recipient): static
    {
        if (!$this->recipients->contains($recipient)) {
            $this->recipients->add($recipient);
            $recipient->setAccount($this);
        }

        return $this;
    }

    public function removeRecipient(Recipient $recipient): static
    {
        if ($this->recipients->removeElement($recipient)) {
            // set the owning side to null (unless already changed)
            if ($recipient->getAccount() === $this) {
                $recipient->setAccount(null);
            }
        }

        return $this;
    }    
    
    /**
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUsers(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->addAccount($this);
        }

        return $this;
    }

    public function getAccountAddress(): ?string
    {
        return $this->accountAddress;
    }

    public function setAccountAddress(?string $accountAddress): static
    {
        $this->accountAddress = $accountAddress;

        return $this;
    }

    public function getAccountPhoneNumber(): ?string
    {
        return $this->accountPhoneNumber;
    }

    public function setAccountPhoneNumber(?string $accountPhoneNumber): static
    {
        $this->accountPhoneNumber = $accountPhoneNumber;

        return $this;
    }

    public function getAccountEmail(): ?string
    {
        return $this->accountEmail;
    }

    public function setAccountEmail(?string $accountEmail): static
    {
        $this->accountEmail = $accountEmail;

        return $this;
    }

    public function getCity(): ?City
    {
        return $this->city;
    }

    public function setCity(?City $city): static
    {
        $this->city = $city;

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

    public function __toString()
    {
        return $this->accountName;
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
            $exitBag->setAccount($this);
        }

        return $this;
    }

    public function removeExitBag(ExitBag $exitBag): static
    {
        if ($this->exitBags->removeElement($exitBag)) {
            // set the owning side to null (unless already changed)
            if ($exitBag->getAccount() === $this) {
                $exitBag->setAccount(null);
            }
        }

        return $this;
    }

    public function getConfig(): ?Config
    {
        return $this->config;
    }

    public function setConfig(Config $config): static
    {
        // set the owning side of the relation if necessary
        if ($config->getAccount() !== $this) {
            $config->setAccount($this);
        }

        $this->config = $config;

        return $this;
    }
}
