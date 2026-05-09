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
    public function findApprovedTopics(int $maxResults = 200): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.status = :status')
            ->setParameter('status', ForumStatus::APPROVED)
            ->orderBy('t.createdAt', 'DESC')
            ->setMaxResults($maxResults)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return ForumTopic[]
     */
    public function findPendingTopics(int $maxResults = 200): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.status = :status')
            ->setParameter('status', ForumStatus::PENDING)
            ->orderBy('t.createdAt', 'DESC')
            ->setMaxResults($maxResults)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return ForumTopic[]
     */
    public function findByAuthor(User $user, int $maxResults = 200): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.author = :author')
            ->setParameter('author', $user)
            ->orderBy('t.createdAt', 'DESC')
            ->setMaxResults($maxResults)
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

        $qb->orderBy('t.createdAt', $direction)
            ->setMaxResults(200);

        return $qb->getQuery()->getResult();
    }

    /**
     * Recherche par mots-clés dans titre ou contenu (pour l’assistant « mon idée existe déjà ? »).
     *
     * @return ForumTopic[]
     */
    public function findApprovedTopicsContaining(string $search, int $maxResults = 10): array
    {
        $terms = array_filter(preg_split('/\s+/u', trim($search), -1, PREG_SPLIT_NO_EMPTY));
        if ($terms === []) {
            return $this->findApprovedTopics();
        }

        $qb = $this->createQueryBuilder('t')
            ->andWhere('t.status = :status')
            ->setParameter('status', ForumStatus::APPROVED)
            ->orderBy('t.createdAt', 'DESC')
            ->setMaxResults($maxResults);

        $or = $qb->expr()->orX();
        foreach (array_slice($terms, 0, 5) as $i => $term) {
            if (mb_strlen($term) < 2) {
                continue;
            }
            $param = 'term' . $i;
            $or->add($qb->expr()->orX(
                $qb->expr()->like('t.title', ':' . $param),
                $qb->expr()->like('t.content', ':' . $param)
            ));
            $qb->setParameter($param, '%' . addcslashes($term, '%_') . '%');
        }
        if ($or->count() > 0) {
            $qb->andWhere($or);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * All topics for admin list (ordered by createdAt DESC, limited).
     *
     * @return ForumTopic[]
     */
    public function findAllForAdmin(int $maxResults = 500): array
    {
        return $this->createQueryBuilder('t')
            ->orderBy('t.createdAt', 'DESC')
            ->setMaxResults($maxResults)
            ->getQuery()
            ->getResult();
    }
}


