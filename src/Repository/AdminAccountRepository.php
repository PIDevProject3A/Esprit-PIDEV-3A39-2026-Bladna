<?php

namespace App\Repository;

use App\Entity\AdminAccount;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AdminAccount>
 */
class AdminAccountRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AdminAccount::class);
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
        return $this->createQueryBuilder('a')
            ->andWhere('a.email = :email')
            ->setParameter('email', $email)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
