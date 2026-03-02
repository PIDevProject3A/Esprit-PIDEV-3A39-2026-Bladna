<?php

namespace App\Repository;

use App\Entity\RecyclingBuyer;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<RecyclingBuyer>
 */
class RecyclingBuyerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RecyclingBuyer::class);
    }

    /**
     * @return RecyclingBuyer[] Returns an array of RecyclingBuyer objects
     */
    public function findByBuyerType(string $buyerType, int $limit = 100): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.buyerType = :type')
            ->setParameter('type', $buyerType)
            ->orderBy('r.id', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return RecyclingBuyer[] Returns an array of RecyclingBuyer objects
     */
    public function findByUser(int $userId, int $limit = 100): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.user = :userId')
            ->setParameter('userId', $userId)
            ->orderBy('r.id', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
