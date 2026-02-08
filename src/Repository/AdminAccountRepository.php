<?php

namespace App\Repository;

use App\Entity\AdminAccount;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

/**
 * @extends ServiceEntityRepository<AdminAccount>
 */
class AdminAccountRepository extends ServiceEntityRepository implements UserProviderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AdminAccount::class);
    }

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        $email = trim($identifier);
        $user = $this->findOneBy(['email' => $email]);

        // Si pas trouvé et que l'email ressemble à "xxx@gmail" sans .com, réessayer avec .com
        if (!$user instanceof AdminAccount && $email !== '' && !str_contains(substr($email, strrpos($email, '@') ?: 0), '.')) {
            $user = $this->findOneBy(['email' => $email . '.com']);
        }

        if (!$user instanceof AdminAccount) {
            throw new \Symfony\Component\Security\Core\Exception\UserNotFoundException(sprintf('Admin avec email "%s" introuvable.', $email));
        }
        return $user;
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        if (!$user instanceof AdminAccount) {
            throw new \Symfony\Component\Security\Core\Exception\UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }
        return $this->loadUserByIdentifier($user->getUserIdentifier());
    }

    public function supportsClass(string $class): bool
    {
        return AdminAccount::class === $class || is_subclass_of($class, AdminAccount::class);
    }

    /**
     * @return AdminAccount[] Returns an array of AdminAccount objects
     */
    public function findByAdminType(string $adminType): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.adminType = :type')
            ->setParameter('type', $adminType)
            ->orderBy('a.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findOneByEmail(string $email): ?AdminAccount
    {
        return $this->findOneBy(['email' => trim($email)]);
    }
}
