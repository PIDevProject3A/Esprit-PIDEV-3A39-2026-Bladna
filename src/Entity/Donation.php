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

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $amount = null;

    #[ORM\Column(enumType: DonationType::class)]
    private ?DonationType $donationType = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $donationDate = null;

    #[ORM\Column(enumType: TransactionStatus::class)]
    private ?TransactionStatus $transactionStatus = null;

    // Fields for Goods donations
    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $goodsType = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $goodsDescription = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $goodsQuantity = null;

    #[ORM\Column(type: Types::STRING, length: 100, nullable: true)]
    private ?string $goodsCondition = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $estimatedValue = null;

    // Fields for Services donations
    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $serviceType = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $serviceDescription = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $estimatedHours = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $skills = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $availabilityDate = null;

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

    /**
     * @internal Set by application, not for external modification
     */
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

    // Goods getters and setters
    public function getGoodsType(): ?string
    {
        return $this->goodsType;
    }

    public function setGoodsType(?string $goodsType): static
    {
        $this->goodsType = $goodsType;
        return $this;
    }

    public function getGoodsDescription(): ?string
    {
        return $this->goodsDescription;
    }

    public function setGoodsDescription(?string $goodsDescription): static
    {
        $this->goodsDescription = $goodsDescription;
        return $this;
    }

    public function getGoodsQuantity(): ?int
    {
        return $this->goodsQuantity;
    }

    public function setGoodsQuantity(?int $goodsQuantity): static
    {
        $this->goodsQuantity = $goodsQuantity;
        return $this;
    }

    public function getGoodsCondition(): ?string
    {
        return $this->goodsCondition;
    }

    public function setGoodsCondition(?string $goodsCondition): static
    {
        $this->goodsCondition = $goodsCondition;
        return $this;
    }

    public function getEstimatedValue(): ?string
    {
        return $this->estimatedValue;
    }

    public function setEstimatedValue(?string $estimatedValue): static
    {
        $this->estimatedValue = $estimatedValue;
        return $this;
    }

    // Services getters and setters
    public function getServiceType(): ?string
    {
        return $this->serviceType;
    }

    public function setServiceType(?string $serviceType): static
    {
        $this->serviceType = $serviceType;
        return $this;
    }

    public function getServiceDescription(): ?string
    {
        return $this->serviceDescription;
    }

    public function setServiceDescription(?string $serviceDescription): static
    {
        $this->serviceDescription = $serviceDescription;
        return $this;
    }

    public function getEstimatedHours(): ?int
    {
        return $this->estimatedHours;
    }

    public function setEstimatedHours(?int $estimatedHours): static
    {
        $this->estimatedHours = $estimatedHours;
        return $this;
    }

    public function getSkills(): ?string
    {
        return $this->skills;
    }

    public function setSkills(?string $skills): static
    {
        $this->skills = $skills;
        return $this;
    }

    public function getAvailabilityDate(): ?\DateTimeInterface
    {
        return $this->availabilityDate;
    }

    public function setAvailabilityDate(?\DateTimeInterface $availabilityDate): static
    {
        $this->availabilityDate = $availabilityDate;
        return $this;
    }
}
