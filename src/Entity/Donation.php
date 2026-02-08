<?php

namespace App\Entity;

use App\Enum\DonationType;
use App\Enum\TransactionStatus;
use App\Repository\DonationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DonationRepository::class)]
#[ORM\Table(name: 'donations')]
class Donation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'donations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $amount = null;

    #[ORM\Column(enumType: DonationType::class)]
    private ?DonationType $donationType = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $donationDate = null;

    #[ORM\Column(enumType: TransactionStatus::class)]
    private ?TransactionStatus $transactionStatus = null;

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

    public function getAmount(): ?string
    {
        return $this->amount;
    }

    public function setAmount(string $amount): static
    {
        $this->amount = $amount;
        return $this;
    }

    public function getDonationType(): ?DonationType
    {
        return $this->donationType;
    }

    public function setDonationType(DonationType $donationType): static
    {
        $this->donationType = $donationType;
        return $this;
    }

    public function getDonationDate(): ?\DateTimeInterface
    {
        return $this->donationDate;
    }

    public function setDonationDate(\DateTimeInterface $donationDate): static
    {
        $this->donationDate = $donationDate;
        return $this;
    }

    public function getTransactionStatus(): ?TransactionStatus
    {
        return $this->transactionStatus;
    }

    public function setTransactionStatus(TransactionStatus $transactionStatus): static
    {
        $this->transactionStatus = $transactionStatus;
        return $this;
    }
}
