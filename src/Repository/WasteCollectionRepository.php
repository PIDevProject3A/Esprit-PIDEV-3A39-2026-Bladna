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

    /**
     * @return WasteCollection[]
     */
    public function search(?string $location = null, ?string $wasteType = null, ?string $status = null, ?int $userId = null): array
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
            ->getQuery()
            ->getResult();
    }
    /**
     * @return array
     */
    public function getStatsByType(int $userId): array
    {
        return $this->createQueryBuilder('w')
            ->select('w.wasteType, SUM(w.quantity) as totalQuantity')
            ->andWhere('w.collector = :userId')
            ->setParameter('userId', $userId)
            ->groupBy('w.wasteType')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return array
     */
    public function getStatsByDate(int $userId): array
    {
        return $this->createQueryBuilder('w')
            ->select('SUBSTRING(w.collectionDate, 1, 10) as date, COUNT(w.id) as count')
            ->andWhere('w.collector = :userId')
            ->setParameter('userId', $userId)
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->setMaxResults(30)
            ->getQuery()
            ->getResult();
    }
}
