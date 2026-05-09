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
    public function findApprovedByTopic(ForumTopic $topic, int $maxResults = 500): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.topic = :topic')
            ->andWhere('r.status = :status')
            ->setParameter('topic', $topic)
            ->setParameter('status', ForumStatus::APPROVED)
            ->orderBy('r.createdAt', 'ASC')
            ->setMaxResults($maxResults)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return ForumResponse[]
     */
    public function findByTopic(ForumTopic $topic, int $maxResults = 500): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.topic = :topic')
            ->setParameter('topic', $topic)
            ->orderBy('r.createdAt', 'ASC')
            ->setMaxResults($maxResults)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return ForumResponse[]
     */
    public function findPendingResponses(int $maxResults = 200): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.status = :status')
            ->setParameter('status', ForumStatus::PENDING)
            ->orderBy('r.createdAt', 'DESC')
            ->setMaxResults($maxResults)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return ForumResponse[]
     */
    public function findByAuthor(\App\Entity\User $user, int $maxResults = 200): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.author = :author')
            ->setParameter('author', $user)
            ->orderBy('r.createdAt', 'DESC')
            ->setMaxResults($maxResults)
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
        $qb->orderBy('r.createdAt', $orderBy)
            ->setMaxResults(200);

        return $qb->getQuery()->getResult();
    }

    /**
     * All responses for admin list (ordered by createdAt DESC, limited).
     *
     * @return ForumResponse[]
     */
    public function findAllForAdmin(int $maxResults = 500): array
    {
        return $this->createQueryBuilder('r')
            ->orderBy('r.createdAt', 'DESC')
            ->setMaxResults($maxResults)
            ->getQuery()
            ->getResult();
    }
}
