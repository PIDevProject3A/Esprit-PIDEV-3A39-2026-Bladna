<?php

namespace App\Repository;

use App\Entity\Donation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Donation>
 */
class DonationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Donation::class);
    }

    /**
     * @return Donation[] Returns an array of Donation objects
     */
    public function findByUser(int $userId, int $limit = 100): array
    {
        return $this->createQueryBuilder('d')
            ->andWhere('d.user = :userId')
            ->setParameter('userId', $userId)
            ->orderBy('d.donationDate', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Donation[] Returns an array of Donation objects
     */
    public function findByDonationType(string $donationType, int $limit = 100): array
    {
        return $this->createQueryBuilder('d')
            ->andWhere('d.donationType = :type')
            ->setParameter('type', $donationType)
            ->orderBy('d.donationDate', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Donation[] Returns an array of Donation objects
     */
    public function findByTransactionStatus(string $status, int $limit = 100): array
    {
        return $this->createQueryBuilder('d')
            ->andWhere('d.transactionStatus = :status')
            ->setParameter('status', $status)
            ->orderBy('d.donationDate', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function getTotalDonationAmount(): float
    {
        $result = $this->createQueryBuilder('d')
            ->select('SUM(d.amount)')
            ->getQuery()
            ->getSingleScalarResult();

        return (float) ($result ?? 0);
    }
}
