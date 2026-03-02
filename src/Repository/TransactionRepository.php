<?php

namespace App\Repository;

use App\Entity\Transaction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Transaction>
 */
class TransactionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Transaction::class);
    }

    /**
     * @return Transaction[] Returns an array of Transaction objects
     */
    public function findBySourceUser(int $userId, int $limit = 100): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.sourceUser = :userId')
            ->setParameter('userId', $userId)
            ->orderBy('t.transactionDate', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Transaction[] Returns an array of Transaction objects
     */
    public function findByTargetUser(int $userId, int $limit = 100): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.targetUser = :userId')
            ->setParameter('userId', $userId)
            ->orderBy('t.transactionDate', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Transaction[] Returns an array of Transaction objects
     */
    public function findByPaymentStatus(string $status, int $limit = 100): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.paymentStatus = :status')
            ->setParameter('status', $status)
            ->orderBy('t.transactionDate', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Transaction[] Returns an array of Transaction objects
     */
    public function findByTransactionType(string $type, int $limit = 100): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.transactionType = :type')
            ->setParameter('type', $type)
            ->orderBy('t.transactionDate', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
