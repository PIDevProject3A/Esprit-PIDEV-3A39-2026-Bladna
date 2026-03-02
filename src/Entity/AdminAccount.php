<?php

namespace App\Entity;

use App\Enum\AdminType;
use App\Repository\AdminAccountRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use SensitiveParameter;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Annotation\Ignore;

#[ORM\Entity(repositoryClass: AdminAccountRepository::class)]
#[ORM\Table(name: 'admin_accounts')]
#[ORM\HasLifecycleCallbacks]
class AdminAccount implements UserInterface, PasswordAuthenticatedUserInterface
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

    #[ORM\Column(length: 255)]
    #[Ignore]
    private ?string $password = null;

    #[ORM\Column(enumType: AdminType::class)]
    private ?AdminType $adminType = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\PrePersist]
    public function setCreatedAtValue(): void
    {
        $this->createdAt = new \DateTime();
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

    public function setPassword(#[SensitiveParameter] string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function getAdminType(): ?AdminType
    {
        return $this->adminType;
    }

    public function setAdminType(AdminType $adminType): static
    {
        $this->adminType = $adminType;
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

    // UserInterface methods
    public function getRoles(): array
    {
        $roles = ['ROLE_ADMIN'];
        
        // Add specific role based on admin type
        if ($this->adminType === AdminType::USER_MANAGER) {
            $roles[] = 'ROLE_ADMIN_USER_MANAGER';
        }
        if ($this->adminType === AdminType::EVENT_MANAGER) {
            $roles[] = 'ROLE_ADMIN_EVENT_MANAGER';
        }
        if ($this->adminType === AdminType::FINANCE_MANAGER) {
            $roles[] = 'ROLE_ADMIN_FINANCE_MANAGER';
        }

        return array_unique($roles);
    }

    public function eraseCredentials(): void
    {
        // Clear temporary sensitive data if any
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }
}
