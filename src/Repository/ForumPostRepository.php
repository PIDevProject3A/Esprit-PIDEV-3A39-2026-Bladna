<?php

namespace App\Repository;

use App\Entity\ForumPost;
use App\Entity\ForumTopic;
use App\Enum\ForumStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ForumPost>
 */
class ForumPostRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ForumPost::class);
    }

    /**
     * @return ForumPost[]
     */
    public function findApprovedByTopic(ForumTopic $topic): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.topic = :topic')
            ->andWhere('p.status = :status')
            ->setParameter('topic', $topic)
            ->setParameter('status', ForumStatus::APPROVED)
            ->orderBy('p.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return ForumPost[]
     */
    public function findPendingPosts(): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.status = :status')
            ->setParameter('status', ForumStatus::PENDING)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return ForumPost[]
     */
    public function findByAuthor(\App\Entity\User $user): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.author = :author')
            ->setParameter('author', $user)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return ForumPost[]
     */
    public function findByAuthorWithFilters(
        \App\Entity\User $user,
        ?ForumStatus $status,
        ?int $topicId,
        string $order = 'desc'
    ): array {
        $qb = $this->createQueryBuilder('p')
            ->andWhere('p.author = :author')
            ->setParameter('author', $user);

        if ($status !== null) {
            $qb->andWhere('p.status = :status')
               ->setParameter('status', $status);
        }

        if ($topicId !== null) {
            $qb->andWhere('p.topic = :topicId')
               ->setParameter('topicId', $topicId);
        }

        $orderBy = $order === 'asc' ? 'ASC' : 'DESC';
        $qb->orderBy('p.createdAt', $orderBy);

        return $qb->getQuery()->getResult();
    }
}


