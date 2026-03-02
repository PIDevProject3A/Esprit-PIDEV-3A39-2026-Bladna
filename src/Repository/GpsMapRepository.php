<?php

namespace App\Repository;

use App\Entity\GpsMap;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GpsMap>
 */
class GpsMapRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GpsMap::class);
    }

    /**
     * @return GpsMap[] Returns an array of GpsMap objects
     */
    public function findByUser(int $userId, int $limit = 100): array
    {
        return $this->createQueryBuilder('g')
            ->andWhere('g.user = :userId')
            ->setParameter('userId', $userId)
            ->orderBy('g.id', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return GpsMap[] Returns an array of GpsMap objects
     */
    public function findByPointType(string $pointType, int $limit = 100): array
    {
        return $this->createQueryBuilder('g')
            ->andWhere('g.pointType = :type')
            ->setParameter('type', $pointType)
            ->orderBy('g.distance', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return GpsMap[] Returns an array of GpsMap objects within distance
     */
    public function findWithinDistance(float $maxDistance, int $limit = 100): array
    {
        return $this->createQueryBuilder('g')
            ->andWhere('g.distance <= :maxDistance')
            ->setParameter('maxDistance', $maxDistance)
            ->orderBy('g.distance', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
