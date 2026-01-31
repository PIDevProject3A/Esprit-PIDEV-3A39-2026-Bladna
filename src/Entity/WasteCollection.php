<?php

namespace App\Entity;

use App\Enum\WasteType;
use App\Enum\CollectionStatus;
use App\Repository\WasteCollectionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WasteCollectionRepository::class)]
#[ORM\Table(name: 'waste_collection')]
class WasteCollection
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'wasteCollections')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column(length: 255)]
    private ?string $locationName = null;

    #[ORM\Column(enumType: WasteType::class)]
    private ?WasteType $wasteType = null;

    #[ORM\Column]
    private ?float $quantity = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $collectionDate = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $gpsLocation = null;

    #[ORM\Column(enumType: CollectionStatus::class)]
    private ?CollectionStatus $status = null;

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

    public function getLocationName(): ?string
    {
        return $this->locationName;
    }

    public function setLocationName(string $locationName): static
    {
        $this->locationName = $locationName;
        return $this;
    }

    public function getWasteType(): ?WasteType
    {
        return $this->wasteType;
    }

    public function setWasteType(WasteType $wasteType): static
    {
        $this->wasteType = $wasteType;
        return $this;
    }

    public function getQuantity(): ?float
    {
        return $this->quantity;
    }

    public function setQuantity(float $quantity): static
    {
        $this->quantity = $quantity;
        return $this;
    }

    public function getCollectionDate(): ?\DateTimeInterface
    {
        return $this->collectionDate;
    }

    public function setCollectionDate(\DateTimeInterface $collectionDate): static
    {
        $this->collectionDate = $collectionDate;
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

    public function getStatus(): ?CollectionStatus
    {
        return $this->status;
    }

    public function setStatus(CollectionStatus $status): static
    {
        $this->status = $status;
        return $this;
    }
}
