<?php

namespace App\Repository;

use App\Entity\FraudAlert;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<FraudAlert>
 */
class FraudAlertRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FraudAlert::class);
    }

    /**
     * @return FraudAlert[]
     */
    public function findUnresolved(): array
    {
        return $this->createQueryBuilder('f')
            ->innerJoin('f.user', 'u')
            ->addSelect('u')
            ->where('f.resolvedAt IS NULL')
            ->orderBy('f.blockedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function countUnresolved(): int
    {
        return (int) $this->createQueryBuilder('f')
            ->select('COUNT(f.id)')
            ->where('f.resolvedAt IS NULL')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
