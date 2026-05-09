<?php

namespace App\Entity;

use App\Enum\UserType;
use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Attribute\Ignore;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`users`')]
#[ORM\HasLifecycleCallbacks]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $firstName = null;

    #[ORM\Column(length: 255)]
    private ?string $lastName = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $password = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $googleId = null;

    #[ORM\Column(enumType: UserType::class)]
    private ?UserType $userType = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Ignore]
    private ?string $gpsLocation = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $profilePicture = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Ignore]
    private ?string $paymentAccount = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $updatedAt = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Ignore]
    private ?string $resetToken = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    #[Ignore]
    private ?\DateTimeInterface $resetTokenExpiresAt = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Ignore]
    private ?string $azureFacePersonId = null;

        /**
     * Bloqué côté inscriptions (fraude détectée). Seul l'admin peut débloquer.
     */
    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => false])]
    private bool $registrationBlocked = false;

    /**
     * @var Collection<int, WasteCollection>
     */
    #[ORM\OneToMany(targetEntity: WasteCollection::class, mappedBy: 'collector')]
    private Collection $wasteCollections;

    /**
     * @var Collection<int, RecyclingBuyer>
     */
    #[ORM\OneToMany(targetEntity: RecyclingBuyer::class, mappedBy: 'user')]
    private Collection $recyclingBuyers;

    /**
     * @var Collection<int, Donation>
     */
    #[ORM\OneToMany(targetEntity: Donation::class, mappedBy: 'user')]
    private Collection $donations;

    /**
     * @var Collection<int, Event>
     */
    #[ORM\OneToMany(targetEntity: Event::class, mappedBy: 'organizer')]
    private Collection $organizedEvents;

    /**
     * @var Collection<int, Transaction>
     */
    #[ORM\OneToMany(targetEntity: Transaction::class, mappedBy: 'sourceUser')]
    private Collection $sourceTransactions;

    /**
     * @var Collection<int, Transaction>
     */
    #[ORM\OneToMany(targetEntity: Transaction::class, mappedBy: 'targetUser')]
    private Collection $targetTransactions;

    /**
     * @var Collection<int, GpsMap>
     */
    #[ORM\OneToMany(targetEntity: GpsMap::class, mappedBy: 'user')]
    private Collection $gpsMaps;

    /**
     * @var Collection<int, Notification>
     */
    #[ORM\OneToMany(targetEntity: Notification::class, mappedBy: 'user')]
    private Collection $notifications;

    /**
     * @var Collection<int, PaymentSystem>
     */
    #[ORM\OneToMany(targetEntity: PaymentSystem::class, mappedBy: 'user')]
    private Collection $payments;

    public function __construct()
    {
        $this->wasteCollections = new ArrayCollection();
        $this->recyclingBuyers = new ArrayCollection();
        $this->donations = new ArrayCollection();
        $this->organizedEvents = new ArrayCollection();
        $this->sourceTransactions = new ArrayCollection();
        $this->targetTransactions = new ArrayCollection();
        $this->gpsMaps = new ArrayCollection();
        $this->notifications = new ArrayCollection();
        $this->payments = new ArrayCollection();
    }

    #[ORM\PrePersist]
    public function setCreatedAtValue(): void
    {
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
    }

    #[ORM\PreUpdate]
    public function setUpdatedAtValue(): void
    {
        $this->updatedAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(#[\SensitiveParameter] string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function getUserType(): ?UserType
    {
        return $this->userType;
    }

    public function setUserType(UserType $userType): static
    {
        $this->userType = $userType;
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

    public function getProfilePicture(): ?string
    {
        return $this->profilePicture;
    }

    public function setProfilePicture(?string $profilePicture): static
    {
        $this->profilePicture = $profilePicture;
        return $this;
    }

    public function getPaymentAccount(): ?string
    {
        return $this->paymentAccount;
    }

    public function setPaymentAccount(?string $paymentAccount): static
    {
        $this->paymentAccount = $paymentAccount;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeInterface $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    public function getResetToken(): ?string
    {
        return $this->resetToken;
    }

    public function setResetToken(#[\SensitiveParameter] ?string $resetToken): static
    {
        $this->resetToken = $resetToken;
        return $this;
    }

    public function getResetTokenExpiresAt(): ?\DateTimeInterface
    {
        return $this->resetTokenExpiresAt;
    }

    public function setResetTokenExpiresAt(?\DateTimeInterface $resetTokenExpiresAt): static
    {
        $this->resetTokenExpiresAt = $resetTokenExpiresAt;
        return $this;
    }

    public function getAzureFacePersonId(): ?string
    {
        return $this->azureFacePersonId;
    }

    public function setAzureFacePersonId(?string $azureFacePersonId): static
    {
        $this->azureFacePersonId = $azureFacePersonId;
        return $this;
    }
    
    public function isRegistrationBlocked(): bool
    {
        return $this->registrationBlocked;
    }

    public function setRegistrationBlocked(bool $registrationBlocked): static
    {
        $this->registrationBlocked = $registrationBlocked;
        return $this;
    }

    /**
     * @return Collection<int, WasteCollection>
     */
    public function getWasteCollections(): Collection
    {
        return $this->wasteCollections;
    }

    public function addWasteCollection(WasteCollection $wasteCollection): static
    {
        if (!$this->wasteCollections->contains($wasteCollection)) {
            $this->wasteCollections->add($wasteCollection);
            $wasteCollection->setCollector($this);
        }
        return $this;
    }

    public function removeWasteCollection(WasteCollection $wasteCollection): static
    {
        if ($this->wasteCollections->removeElement($wasteCollection)) {
            if ($wasteCollection->getCollector() === $this) {
                $wasteCollection->setCollector(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, RecyclingBuyer>
     */
    public function getRecyclingBuyers(): Collection
    {
        return $this->recyclingBuyers;
    }

    /**
     * @return Collection<int, Donation>
     */
    public function getDonations(): Collection
    {
        return $this->donations;
    }

    /**
     * @return Collection<int, Event>
     */
    public function getOrganizedEvents(): Collection
    {
        return $this->organizedEvents;
    }

    /**
     * @return Collection<int, Transaction>
     */
    public function getSourceTransactions(): Collection
    {
        return $this->sourceTransactions;
    }

    /**
     * @return Collection<int, Transaction>
     */
    public function getTargetTransactions(): Collection
    {
        return $this->targetTransactions;
    }

    /**
     * @return Collection<int, GpsMap>
     */
    public function getGpsMaps(): Collection
    {
        return $this->gpsMaps;
    }

    /**
     * @return Collection<int, Notification>
     */
    public function getNotifications(): Collection
    {
        return $this->notifications;
    }

    /**
     * @return Collection<int, PaymentSystem>
     */
    public function getPayments(): Collection
    {
        return $this->payments;
    }

    public function getGoogleId(): ?string
    {
        return $this->googleId;
    }

    public function setGoogleId(?string $googleId): static
    {
        $this->googleId = $googleId;
        return $this;
    }

    // UserInterface methods
    public function getRoles(): array
    {
        return ['ROLE_USER'];
    }

    public function eraseCredentials(): void
    {
        // Clear temporary sensitive data
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }
}