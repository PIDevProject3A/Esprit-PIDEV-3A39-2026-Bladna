<?php

namespace App\Repository;

use App\Entity\WasteCollection;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<WasteCollection>
 */
class WasteCollectionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, WasteCollection::class);
    }

    /**
     * @return WasteCollection[] Returns an array of WasteCollection objects
     */
    public function findByUser(int $userId): array
    {
        return $this->createQueryBuilder('w')
            ->andWhere('w.collector = :userId')
            ->setParameter('userId', $userId)
            ->orderBy('w.collectionDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return WasteCollection[] Returns an array of WasteCollection objects
     */
    public function findByWasteType(string $wasteType): array
    {
        return $this->createQueryBuilder('w')
            ->andWhere('w.wasteType = :type')
            ->setParameter('type', $wasteType)
            ->orderBy('w.collectionDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return WasteCollection[] Returns an array of WasteCollection objects
     */
    public function findByStatus(string $status): array
    {
        return $this->createQueryBuilder('w')
            ->andWhere('w.status = :status')
            ->setParameter('status', $status)
            ->orderBy('w.collectionDate', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
