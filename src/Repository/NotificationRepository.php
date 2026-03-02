<?php

namespace App\Repository;

use App\Entity\Notification;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Notification>
 */
class NotificationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Notification::class);
    }

    /**
     * @return Notification[] Returns an array of Notification objects
     */
    public function findByUser(int $userId, int $limit = 100): array
    {
        return $this->createQueryBuilder('n')
            ->andWhere('n.user = :userId')
            ->setParameter('userId', $userId)
            ->orderBy('n.sentAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Notification[] Returns an array of unread Notification objects
     */
    public function findUnreadByUser(int $userId, int $limit = 100): array
    {
        return $this->createQueryBuilder('n')
            ->andWhere('n.user = :userId')
            ->andWhere('n.readStatus = :status')
            ->setParameter('userId', $userId)
            ->setParameter('status', 'Unread')
            ->orderBy('n.sentAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Notification[] Returns an array of Notification objects by type
     */
    public function findByNotificationType(string $type, int $limit = 100): array
    {
        return $this->createQueryBuilder('n')
            ->andWhere('n.notificationType = :type')
            ->setParameter('type', $type)
            ->orderBy('n.sentAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function countUnreadByUser(int $userId): int
    {
        return (int) $this->createQueryBuilder('n')
            ->select('COUNT(n.id)')
            ->andWhere('n.user = :userId')
            ->andWhere('n.readStatus = :status')
            ->setParameter('userId', $userId)
            ->setParameter('status', 'Unread')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
