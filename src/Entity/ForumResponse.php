<?php

namespace App\Entity;

use App\Enum\ForumStatus;
use App\Repository\ForumResponseRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Forum reply to a topic.
 * Each response is linked to a topic, an author and a status (pending / approved / rejected).
 */
#[ORM\Entity(repositoryClass: ForumResponseRepository::class)]
#[ORM\Table(name: 'forum_responses')]
#[ORM\Index(columns: ['status'], name: 'idx_forum_response_status')]
#[ORM\Index(columns: ['created_at'], name: 'idx_forum_response_created_at')]
#[ORM\HasLifecycleCallbacks]
class ForumResponse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Reply cannot be empty.')]
    #[Assert\Length(
        min: 3,
        max: 5000,
        minMessage: 'Reply must be at least {{ limit }} characters.',
        maxMessage: 'Reply cannot exceed {{ limit }} characters.'
    )]
    private ?string $content = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Author is required.')]
    private ?User $author = null;

    #[ORM\ManyToOne(inversedBy: 'responses')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Topic is required.')]
    private ?ForumTopic $topic = null;

    #[ORM\Column(enumType: ForumStatus::class)]
    private ?ForumStatus $status = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $updatedAt = null;

    public function __construct()
    {
        $this->status = ForumStatus::PENDING;
    }

    #[ORM\PrePersist]
    public function setCreatedAtValue(): void
    {
        if ($this->createdAt === null) {
            $this->createdAt = new \DateTime();
        }
    }

    #[ORM\PreUpdate]
    public function setUpdatedAtValue(): void
    {
        $this->updatedAt = new \DateTime();
    }

    public function __toString(): string
    {
        $excerpt = $this->content ? (mb_strlen($this->content) > 50 ? mb_substr($this->content, 0, 50) . '…' : $this->content) : '';
        return $this->id ? sprintf('Reply #%d - %s', $this->id, $excerpt) : 'New reply';
    }

    /** @return int|null */
    public function getId(): ?int
    {
        return $this->id;
    }

    /** @return string|null */
    public function getContent(): ?string
    {
        return $this->content;
    }

    /** @return static */
    public function setContent(?string $content): static
    {
        $this->content = $content;
        return $this;
    }

    /** @return User|null */
    public function getAuthor(): ?User
    {
        return $this->author;
    }

    /**
     * @internal Set by the application - should not be modified externally
     * @return static
     */
    public function setAuthor(?User $author): static
    {
        $this->author = $author;
        return $this;
    }

    /** @return ForumTopic|null */
    public function getTopic(): ?ForumTopic
    {
        return $this->topic;
    }

    /** @return static */
    public function setTopic(?ForumTopic $topic): static
    {
        $this->topic = $topic;
        return $this;
    }

    /** @return ForumStatus|null */
    public function getStatus(): ?ForumStatus
    {
        return $this->status;
    }

    /** @return static */
    public function setStatus(ForumStatus $status): static
    {
        $this->status = $status;
        return $this;
    }

    /** @return \DateTimeInterface|null */
    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    /**
     * @internal Managed by lifecycle callbacks
     * @return static
     */
    public function setCreatedAt(\DateTimeInterface $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    /** @return \DateTimeInterface|null */
    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    /**
     * @internal Managed by lifecycle callbacks
     * @return static
     */
    public function setUpdatedAt(?\DateTimeInterface $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }
}
