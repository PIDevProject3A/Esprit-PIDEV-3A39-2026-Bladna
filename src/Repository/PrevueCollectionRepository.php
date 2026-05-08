<?php

namespace App\Repository;

use App\Entity\PrevueCollection;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PrevueCollection>
 */
class PrevueCollectionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PrevueCollection::class);
    }

    public function findByCollector(int $collectorId): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.collector = :id')
            ->setParameter('id', $collectorId)
            ->orderBy('p.collectionDate', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
