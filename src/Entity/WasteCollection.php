<?php

namespace App\Entity;

use App\Enum\WasteType;
use App\Enum\CollectionStatus;
use App\Repository\WasteCollectionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: WasteCollectionRepository::class)]
#[ORM\Table(name: 'waste_collection')]
class WasteCollection
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'wasteCollections')]
    #[ORM\JoinColumn(nullable: true)]
    private ?User $collector = null;

    #[ORM\Column(name: 'location_name', length: 255)]
    #[Assert\NotBlank(message: "La localisation est obligatoire")]
    private ?string $location = null;

    #[ORM\Column(enumType: WasteType::class)]
    private ?WasteType $wasteType = null;

    #[ORM\Column]
    #[Assert\Positive(message: "La quantité doit être positive")]
    #[Assert\NotBlank(message: "La quantité est obligatoire")]
    private ?float $quantity = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Assert\NotNull(message: "La date de collecte est obligatoire")]
    private ?\DateTimeInterface $collectionDate = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $gpsLocation = null;

    #[ORM\Column(enumType: CollectionStatus::class)]
    private ?CollectionStatus $status = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $updatedAt = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $unit = null;

    public function __construct()
    {
        $this->status = CollectionStatus::PENDING;
        $this->createdAt = new \DateTime();
        $this->collectionDate = new \DateTime();
        $this->unit = 'kg';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCollector(): ?User
    {
        return $this->collector;
    }

    public function setCollector(?User $collector): static
    {
        $this->collector = $collector;
        return $this;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function setLocation(string $location): static
    {
        $this->location = $location;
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

    /**
     * @internal Set by application, not for external modification
     */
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

    public function getStatusLabel(): ?string
    {
        return $this->status?->getLabel();
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    /**
     * @internal Managed by lifecycle callbacks
     */
    public function setCreatedAt(\DateTimeInterface $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    /**
     * @internal Managed by lifecycle callbacks
     */
    public function setUpdatedAt(?\DateTimeInterface $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    public function getUnit(): ?string
    {
        return $this->unit;
    }

    public function setUnit(?string $unit): static
    {
        $this->unit = $unit;
        return $this;
    }

    public function __toString(): string
    {
        return sprintf('Collecte #%d', $this->id ?? 0);
    }
}
