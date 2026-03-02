<?php

namespace App\Entity;

use App\Repository\TransparencyDashboardRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TransparencyDashboardRepository::class)]
#[ORM\Table(name: 'transparency_dashboard')]
class TransparencyDashboard
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $totalWasteCollected = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $totalAmountRaised = null;

    #[ORM\Column(nullable: true)]
    private ?int $totalTreesPlanted = null;

    #[ORM\Column(nullable: true)]
    private ?int $eventsPlanned = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $budgetAllocated = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $budgetUsed = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTotalWasteCollected(): ?string
    {
        return $this->totalWasteCollected;
    }

    public function setTotalWasteCollected(?string $totalWasteCollected): static
    {
        $this->totalWasteCollected = $totalWasteCollected;
        return $this;
    }

    public function getTotalAmountRaised(): ?string
    {
        return $this->totalAmountRaised;
    }

    public function setTotalAmountRaised(?string $totalAmountRaised): static
    {
        $this->totalAmountRaised = $totalAmountRaised;
        return $this;
    }

    public function getTotalTreesPlanted(): ?int
    {
        return $this->totalTreesPlanted;
    }

    public function setTotalTreesPlanted(?int $totalTreesPlanted): static
    {
        $this->totalTreesPlanted = $totalTreesPlanted;
        return $this;
    }

    public function getEventsPlanned(): ?int
    {
        return $this->eventsPlanned;
    }

    public function setEventsPlanned(?int $eventsPlanned): static
    {
        $this->eventsPlanned = $eventsPlanned;
        return $this;
    }

    public function getBudgetAllocated(): ?string
    {
        return $this->budgetAllocated;
    }

    public function setBudgetAllocated(?string $budgetAllocated): static
    {
        $this->budgetAllocated = $budgetAllocated;
        return $this;
    }

    public function getBudgetUsed(): ?string
    {
        return $this->budgetUsed;
    }

    public function setBudgetUsed(?string $budgetUsed): static
    {
        $this->budgetUsed = $budgetUsed;
        return $this;
    }
}
