<?php

namespace App\Repository;

use App\Entity\ForumResponse;
use App\Entity\ForumTopic;
use App\Enum\ForumStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ForumResponse>
 */
class ForumResponseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ForumResponse::class);
    }

    /**
     * @return ForumResponse[]
     */
    public function findApprovedByTopic(ForumTopic $topic): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.topic = :topic')
            ->andWhere('r.status = :status')
            ->setParameter('topic', $topic)
            ->setParameter('status', ForumStatus::APPROVED)
            ->orderBy('r.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return ForumResponse[]
     */
    public function findByTopic(ForumTopic $topic): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.topic = :topic')
            ->setParameter('topic', $topic)
            ->orderBy('r.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return ForumResponse[]
     */
    public function findPendingResponses(): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.status = :status')
            ->setParameter('status', ForumStatus::PENDING)
            ->orderBy('r.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return ForumResponse[]
     */
    public function findByAuthor(\App\Entity\User $user): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.author = :author')
            ->setParameter('author', $user)
            ->orderBy('r.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return ForumResponse[]
     */
    public function findByAuthorWithFilters(
        \App\Entity\User $user,
        ?ForumStatus $status,
        ?int $topicId,
        string $order = 'desc'
    ): array {
        $qb = $this->createQueryBuilder('r')
            ->andWhere('r.author = :author')
            ->setParameter('author', $user);

        if ($status !== null) {
            $qb->andWhere('r.status = :status')
               ->setParameter('status', $status);
        }

        if ($topicId !== null) {
            $qb->andWhere('r.topic = :topicId')
               ->setParameter('topicId', $topicId);
        }

        $orderBy = $order === 'asc' ? 'ASC' : 'DESC';
        $qb->orderBy('r.createdAt', $orderBy);

        return $qb->getQuery()->getResult();
    }
}
