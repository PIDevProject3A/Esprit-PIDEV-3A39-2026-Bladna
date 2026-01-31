<?php

namespace App\Entity;

use App\Enum\BuyerType;
use App\Repository\RecyclingBuyerRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RecyclingBuyerRepository::class)]
#[ORM\Table(name: 'recycling_buyers')]
class RecyclingBuyer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'recyclingBuyers')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column(enumType: BuyerType::class)]
    private ?BuyerType $buyerType = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $gpsLocation = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $conditions = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $contactPhone = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $contactEmail = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $website = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;
        return $this;
    }

    public function getBuyerType(): ?BuyerType
    {
        return $this->buyerType;
    }

    public function setBuyerType(BuyerType $buyerType): static
    {
        $this->buyerType = $buyerType;
        return $this;
    }

    public function getGpsLocation(): ?string
    {
        return $this->gpsLocation;
    }

    public function setGpsLocation(?string $gpsLocation): static
    {
        $this->gpsLocation = $gpsLocation;
        return $this;
    }

    public function getConditions(): ?string
    {
        return $this->conditions;
    }

    public function setConditions(?string $conditions): static
    {
        $this->conditions = $conditions;
        return $this;
    }

    public function getContactPhone(): ?string
    {
        return $this->contactPhone;
    }

    public function setContactPhone(?string $contactPhone): static
    {
        $this->contactPhone = $contactPhone;
        return $this;
    }

    public function getContactEmail(): ?string
    {
        return $this->contactEmail;
    }

    public function setContactEmail(?string $contactEmail): static
    {
        $this->contactEmail = $contactEmail;
        return $this;
    }

    public function getWebsite(): ?string
    {
        return $this->website;
    }

    public function setWebsite(?string $website): static
    {
        $this->website = $website;
        return $this;
    }
}
