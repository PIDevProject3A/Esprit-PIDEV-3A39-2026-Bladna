<?php

namespace App\Entity;

use App\Enum\EventStatus;
use App\Repository\EventRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EventRepository::class)]
#[ORM\Table(name: 'events')]
class Event
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'The event name is required.')]
    #[Assert\Length(min: 3, max: 255, minMessage: 'The name must contain at least {{ limit }} characters.', maxMessage: 'The name cannot exceed {{ limit }} characters.')]
    #[Assert\Regex(pattern: '/^.+\s.+/u', message: 'The event name must contain at least two words (e.g. "Clean Up Day").')]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 5000, maxMessage: 'The description cannot exceed {{ limit }} characters.')]
    private ?string $description = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Assert\NotNull(message: 'The date and time are required.')]
    private ?\DateTimeInterface $eventDate = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'The location is required.')]
    #[Assert\Length(min: 2, max: 255, minMessage: 'The location must contain at least {{ limit }} characters.', maxMessage: 'The location cannot exceed {{ limit }} characters.')]
    #[Assert\Regex(pattern: '/^[\p{L}\p{N}\s\-\.\',]+$/u', message: 'The location contains invalid characters.')]
    private ?string $location = null;

    #[ORM\ManyToOne(inversedBy: 'organizedEvents')]
    #[ORM\JoinColumn(nullable: true)]
    private ?User $organizer = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    #[Assert\NotBlank(message: 'The budget is required.')]
    #[Assert\Positive(message: 'The budget must be a positive amount.')]
    private ?string $budget = null;

    #[ORM\Column(enumType: EventStatus::class)]
    #[Assert\NotNull(message: 'The status is required.')]
    private ?EventStatus $status = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $photos = null;

    /**
     * Nombre maximum de places (null = illimité). Saisi par l'event manager.
     */
    #[ORM\Column(nullable: true)]
    #[Assert\Positive(message: 'The number of places must be at least 1.')]
    private ?int $maxPlaces = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $paymentType = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $eventType = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;
        return $this;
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

    public function getEventDate(): ?\DateTimeInterface
    {
        return $this->eventDate;
    }

    public function setEventDate(?\DateTimeInterface $eventDate): static
    {
        $this->eventDate = $eventDate;
        return $this;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function setLocation(?string $location): static
    {
        $this->location = $location;
        return $this;
    }

    public function getOrganizer(): ?User
    {
        return $this->organizer;
    }

    public function setOrganizer(?User $organizer): static
    {
        $this->organizer = $organizer;
        return $this;
    }

    public function getBudget(): ?string
    {
        return $this->budget;
    }

    public function setBudget(?string $budget): static
    {
        $this->budget = $budget;
        return $this;
    }

    public function getStatus(): ?EventStatus
    {
        return $this->status;
    }

    public function setStatus(?EventStatus $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function getPhotos(): ?string
    {
        return $this->photos;
    }

    public function setPhotos(?string $photos): static
    {
        $this->photos = $photos;
        return $this;
    }

    /**
     * Retourne les URLs des photos sous forme de tableau (stockage JSON en BDD).
     *
     * @return string[]
     */
    public function getPhotosArray(): array
    {
        if ($this->photos === null || $this->photos === '') {
            return [];
        }
        $decoded = json_decode($this->photos, true);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Enregistre les URLs des photos (tableau encodé en JSON).
     *
     * @param string[] $urls
     */
    public function setPhotosFromArray(array $urls): static
    {
        $this->photos = $urls === [] ? null : json_encode($urls);
        return $this;
    }

    public function getMaxPlaces(): ?int
    {
        return $this->maxPlaces;
    }

    public function setMaxPlaces(?int $maxPlaces): static
    {
        $this->maxPlaces = $maxPlaces;
        return $this;
    }

    public function getPaymentType(): ?string
    {
        return $this->paymentType;
    }

    public function setPaymentType(?string $paymentType): static
    {
        $this->paymentType = $paymentType;
        return $this;
    }

    public function getEventType(): ?string
    {
        return $this->eventType;
    }

    public function setEventType(?string $eventType): static
    {
        $this->eventType = $eventType;
        return $this;
    }
}
