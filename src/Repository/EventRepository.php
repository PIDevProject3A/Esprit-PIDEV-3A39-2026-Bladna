<?php

namespace App\Repository;

use App\Entity\Event;
use App\Enum\EventStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Event>
 */
class EventRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Event::class);
    }

    /**
     * Recherche et filtre les événements par lieu et/ou statut.
     *
     * @return Event[]
     */
    public function searchByLocationAndStatus(?string $location = null, ?string $status = null): array
    {
        $qb = $this->createQueryBuilder('e')
            ->orderBy('e.eventDate', 'DESC');

        if ($location !== null && $location !== '') {
            $qb->andWhere('e.location LIKE :location')
                ->setParameter('location', '%' . $location . '%');
        }

        if ($status !== null && $status !== '') {
            $enumStatus = EventStatus::tryFrom($status);
            if ($enumStatus !== null) {
                $qb->andWhere('e.status = :status')
                    ->setParameter('status', $enumStatus);
            }
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * @return Event[] Returns an array of Event objects
     */
    public function findByOrganizer(int $organizerId): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.organizer = :organizerId')
            ->setParameter('organizerId', $organizerId)
            ->orderBy('e.eventDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Event[] Returns an array of Event objects
     */
    public function findByStatus(string $status): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.status = :status')
            ->setParameter('status', $status)
            ->orderBy('e.eventDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Event[] Returns an array of upcoming Event objects
     */
    public function findUpcomingEvents(): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.eventDate > :now')
            ->setParameter('now', new \DateTime())
            ->orderBy('e.eventDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Derniers événements (par date, les plus récents en premier), pour l’assistant forum.
     *
     * @return Event[]
     */
    public function findRecentEvents(int $maxResults = 15): array
    {
        return $this->createQueryBuilder('e')
            ->orderBy('e.eventDate', 'DESC')
            ->setMaxResults($maxResults)
            ->getQuery()
            ->getResult();
    }
}
