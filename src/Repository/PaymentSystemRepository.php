<?php

namespace App\Repository;

use App\Entity\PaymentSystem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PaymentSystem>
 */
class PaymentSystemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PaymentSystem::class);
    }

    /**
     * @return PaymentSystem[] Returns an array of PaymentSystem objects
     */
    public function findByUser(int $userId): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.user = :userId')
            ->setParameter('userId', $userId)
            ->orderBy('p.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return PaymentSystem[] Returns an array of PaymentSystem objects
     */
    public function findByPaymentStatus(string $status): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.paymentStatus = :status')
            ->setParameter('status', $status)
            ->orderBy('p.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return PaymentSystem[] Returns an array of PaymentSystem objects
     */
    public function findByPaymentMethod(string $method): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.paymentMethod = :method')
            ->setParameter('method', $method)
            ->orderBy('p.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return PaymentSystem[] Returns an array of PaymentSystem objects
     */
    public function findByTransaction(int $transactionId): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.transaction = :transactionId')
            ->setParameter('transactionId', $transactionId)
            ->orderBy('p.id', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
