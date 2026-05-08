<?php

namespace App\Entity;

use App\Enum\CollectionStatus;
use App\Repository\PrevueCollectionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PrevueCollectionRepository::class)]
#[ORM\Table(name: 'prevue_collection')]
class PrevueCollection
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(name: 'type_collection', length: 255)]
    #[Assert\NotBlank(message: "Le type de collecte est obligatoire")]
    private ?string $typeCollection = null;

    #[ORM\Column(name: 'quantite')]
    #[Assert\Positive(message: "La quantité doit être positive")]
    #[Assert\NotBlank(message: "La quantité est obligatoire")]
    private ?float $quantite = null;

    #[ORM\Column(name: 'statut', enumType: CollectionStatus::class)]
    private ?CollectionStatus $statut = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'waste_collection_id', referencedColumnName: 'id', onDelete: 'SET NULL')]
    private ?WasteCollection $wasteCollection = null;

    #[ORM\Column(name: 'collection_date', type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $collectionDate = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $unit = 'kg';

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'collector_id', referencedColumnName: 'id', nullable: false)]
    private ?User $collector = null;

    public function __construct()
    {
        $this->statut = CollectionStatus::PENDING;
        $this->unit = 'kg';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTypeCollection(): ?string
    {
        return $this->typeCollection;
    }

    public function setTypeCollection(string $typeCollection): static
    {
        $this->typeCollection = $typeCollection;
        return $this;
    }

    public function getQuantite(): ?float
    {
        return $this->quantite;
    }

    public function setQuantite(float $quantite): static
    {
        $this->quantite = $quantite;
        return $this;
    }

    public function getStatut(): ?CollectionStatus
    {
        return $this->statut;
    }

    public function setStatut(CollectionStatus $statut): static
    {
        $this->statut = $statut;
        return $this;
    }

    public function getWasteCollection(): ?WasteCollection
    {
        return $this->wasteCollection;
    }

    public function setWasteCollection(?WasteCollection $wasteCollection): static
    {
        $this->wasteCollection = $wasteCollection;
        return $this;
    }

    public function getCollectionDate(): ?\DateTimeInterface
    {
        return $this->collectionDate;
    }

    public function setCollectionDate(?\DateTimeInterface $collectionDate): static
    {
        $this->collectionDate = $collectionDate;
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

    public function getCollector(): ?User
    {
        return $this->collector;
    }

    public function setCollector(?User $collector): static
    {
        $this->collector = $collector;
        return $this;
    }
}
