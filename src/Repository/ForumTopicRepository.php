<?php

namespace App\Repository;

use App\Entity\ForumTopic;
use App\Entity\User;
use App\Enum\ForumStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ForumTopic>
 */
class ForumTopicRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ForumTopic::class);
    }

    /**
     * @return ForumTopic[]
     */
    public function findApprovedTopics(): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.status = :status')
            ->setParameter('status', ForumStatus::APPROVED)
            ->orderBy('t.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return ForumTopic[]
     */
    public function findPendingTopics(): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.status = :status')
            ->setParameter('status', ForumStatus::PENDING)
            ->orderBy('t.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return ForumTopic[]
     */
    public function findByAuthor(User $user): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.author = :author')
            ->setParameter('author', $user)
            ->orderBy('t.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return ForumTopic[]
     */
    public function findByAuthorWithFilters(
        User $user,
        ?ForumStatus $status,
        ?int $categoryId,
        string $order = 'desc'
    ): array {
        $qb = $this->createQueryBuilder('t')
            ->andWhere('t.author = :author')
            ->setParameter('author', $user);

        if ($status !== null) {
            $qb->andWhere('t.status = :status')
               ->setParameter('status', $status);
        }

        if ($categoryId !== null) {
            $qb->andWhere('t.category = :categoryId')
               ->setParameter('categoryId', $categoryId);
        }

        $direction = strtolower($order) === 'asc' ? 'ASC' : 'DESC';

        $qb->orderBy('t.createdAt', $direction);

        return $qb->getQuery()->getResult();
    }
}


