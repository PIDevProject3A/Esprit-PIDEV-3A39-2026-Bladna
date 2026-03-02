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
    public function findByUser(int $userId, int $limit = 100): array
    {
        return $this->createQueryBuilder('w')
            ->andWhere('w.collector = :userId')
            ->setParameter('userId', $userId)
            ->orderBy('w.collectionDate', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return WasteCollection[] Returns an array of WasteCollection objects
     */
    public function findByWasteType(string $wasteType, int $limit = 100): array
    {
        return $this->createQueryBuilder('w')
            ->andWhere('w.wasteType = :type')
            ->setParameter('type', $wasteType)
            ->orderBy('w.collectionDate', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return WasteCollection[] Returns an array of WasteCollection objects
     */
    public function findByStatus(string $status, int $limit = 100): array
    {
        return $this->createQueryBuilder('w')
            ->andWhere('w.status = :status')
            ->setParameter('status', $status)
            ->orderBy('w.collectionDate', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return WasteCollection[]
     */
    public function search(?string $location = null, ?string $wasteType = null, ?string $status = null, ?int $userId = null, int $limit = 100): array
    {
        $qb = $this->createQueryBuilder('w');

        if ($userId !== null) {
            $qb->andWhere('w.collector = :userId')
                ->setParameter('userId', $userId);
        }

        if ($location !== null && $location !== '') {
            $qb->andWhere('w.location LIKE :location')
                ->setParameter('location', '%' . $location . '%');
        }

        if ($wasteType !== null && $wasteType !== '') {
            $qb->andWhere('w.wasteType = :wasteType')
                ->setParameter('wasteType', $wasteType);
        }

        if ($status !== null && $status !== '') {
            $qb->andWhere('w.status = :status')
                ->setParameter('status', $status);
        }

        return $qb->orderBy('w.collectionDate', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
