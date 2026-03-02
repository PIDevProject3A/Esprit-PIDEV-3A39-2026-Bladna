<?php

namespace App\Repository;

use App\Entity\Registration;
use App\Enum\PaymentMethod;
use App\Entity\Event;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Registration>
 */
class RegistrationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Registration::class);
    }

    /**
     * @return Registration[]
     */
    public function findByUser($user, array $orderBy = ['registrationDate' => 'DESC'], int $limit = 100): array
    {
        return $this->findBy(['user' => $user], $orderBy, $limit);
    }

    /**
     * Returns registrations for the user where the event still exists (excludes orphan registrations).
     *
     * @return Registration[]
     */
    public function findByUserWithExistingEvent($user, int $limit = 100): array
    {
        return $this->createQueryBuilder('r')
            ->innerJoin('r.event', 'e')
            ->where('r.user = :user')
            ->setParameter('user', $user)
            ->orderBy('r.registrationDate', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche et filtre les inscriptions de l'utilisateur par nom d'événement et/ou mode de paiement.
     *
     * @return Registration[]
     */
    public function findByUserWithFilters($user, ?string $eventName = null, ?string $paymentMethod = null, int $limit = 100): array
    {
        $qb = $this->createQueryBuilder('r')
            ->innerJoin('r.event', 'e')
            ->where('r.user = :user')
            ->setParameter('user', $user)
            ->orderBy('r.registrationDate', 'DESC')
            ->setMaxResults($limit);

        if ($eventName !== null && $eventName !== '') {
            $qb->andWhere('e.name LIKE :eventName')
                ->setParameter('eventName', '%' . $eventName . '%');
        }

        if ($paymentMethod !== null && $paymentMethod !== '') {
            $enumPayment = PaymentMethod::tryFrom($paymentMethod);
            if ($enumPayment !== null) {
                $qb->andWhere('r.paymentMethod = :paymentMethod')
                    ->setParameter('paymentMethod', $enumPayment);
            }
        }

        return $qb->getQuery()->getResult();
    }

    public function userAlreadyRegistered($user, $event): bool
    {
        return $this->count(['user' => $user, 'event' => $event]) > 0;
    }

    /**
     * Vérifie si l'utilisateur a déjà une inscription pour un autre événement à la même date.
     * Double réservation = fraude (impossible d'assister à 2 événements le même jour).
     */
    public function userHasRegistrationOnSameEventDate(\App\Entity\User $user, Event $event, ?int $excludeRegistrationId = null): bool
    {
        $eventDate = $event->getEventDate();
        if ($eventDate === null) {
            return false;
        }
        $startOfDay = (clone $eventDate)->setTime(0, 0, 0);
        $endOfDay = (clone $eventDate)->setTime(23, 59, 59);

        $qb = $this->createQueryBuilder('r')
            ->select('1')
            ->innerJoin('r.event', 'e')
            ->where('r.user = :user')
            ->andWhere('e.id != :eventId')
            ->andWhere('e.eventDate BETWEEN :startOfDay AND :endOfDay')
            ->setParameter('user', $user)
            ->setParameter('eventId', $event->getId())
            ->setParameter('startOfDay', $startOfDay)
            ->setParameter('endOfDay', $endOfDay)
            ->setMaxResults(1);
        if ($excludeRegistrationId !== null) {
            $qb->andWhere('r.id != :exclude')->setParameter('exclude', $excludeRegistrationId);
        }
        return $qb->getQuery()->getOneOrNullResult() !== null;
    }

    /**
     * Nombre d'inscriptions pour un événement donné.
     */
    public function countByEvent($event): int
    {
        return $this->count(['event' => $event]);
    }

    /**
     * Liste des inscriptions pour un événement (avec user joint).
     *
     * @return Registration[]
     */
    public function findByEvent($event, int $limit = 100): array
    {
        return $this->createQueryBuilder('r')
            ->innerJoin('r.user', 'u')
            ->addSelect('u')
            ->where('r.event = :event')
            ->setParameter('event', $event)
            ->orderBy('r.registrationDate', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Renvoie le nombre d'inscriptions par jour pour un événement donné.
     * Chaque entrée contient : ['day' => 'YYYY-MM-DD', 'registrations' => int].
     *
     * Implémentation 100 % Doctrine (pas de SQL brut) pour éviter les problèmes de nom de colonnes / SGBD.
     *
     * @return array<int, array{day: string, registrations: int}>
     */
    public function getDailyStatsForEvent(Event $event): array
    {
        // Récupérer toutes les inscriptions de cet event, triées par date
        $registrations = $this->createQueryBuilder('r')
            ->where('r.event = :event')
            ->setParameter('event', $event)
            ->orderBy('r.registrationDate', 'ASC')
            ->getQuery()
            ->getResult();

        // Grouper par jour côté PHP
        $stats = [];
        foreach ($registrations as $registration) {
            if (!$registration instanceof Registration) {
                continue;
            }
            $date = $registration->getRegistrationDate();
            if ($date === null) {
                continue;
            }
            $day = $date->format('Y-m-d');
            if (!isset($stats[$day])) {
                $stats[$day] = 0;
            }
            $stats[$day]++;
        }

        // Transformer en tableau indexé trié par jour
        ksort($stats);
        $result = [];
        foreach ($stats as $day => $count) {
            $result[] = ['day' => $day, 'registrations' => $count];
        }

        return $result;
    }

    /**
     * Toutes les inscriptions pour l'entraînement du modèle anti-fraude.
     *
     * @return Registration[]
     */
    public function findAllForFraudTraining(): array
    {
        return $this->createQueryBuilder('r')
            ->innerJoin('r.user', 'u')
            ->innerJoin('r.event', 'e')
            ->addSelect('u', 'e')
            ->orderBy('r.registrationDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Nombre d'inscriptions de l'utilisateur dans la dernière heure (avant une date donnée).
     */
    public function countUserRegistrationsInLastHour(\App\Entity\User $user, \DateTimeInterface $before): int
    {
        $oneHourAgo = (clone $before)->modify('-1 hour');
        return (int) $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->where('r.user = :user')
            ->andWhere('r.registrationDate >= :since')
            ->andWhere('r.registrationDate <= :before')
            ->setParameter('user', $user)
            ->setParameter('since', $oneHourAgo)
            ->setParameter('before', $before)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Stats utilisateur : nombre total d'inscriptions et montant moyen (sans la registration courante).
     */
    public function getUserRegistrationStats(\App\Entity\User $user, ?int $excludeRegistrationId = null): array
    {
        $qb = $this->createQueryBuilder('r')
            ->select('COUNT(r.id) as cnt', 'AVG(r.amount) as avg_amount')
            ->where('r.user = :user')
            ->setParameter('user', $user);
        if ($excludeRegistrationId !== null) {
            $qb->andWhere('r.id != :exclude')->setParameter('exclude', $excludeRegistrationId);
        }
        $result = $qb->getQuery()->getSingleResult();
        return [
            'count' => (int) ($result['cnt'] ?? 0),
            'avg_amount' => $result['avg_amount'] !== null ? (float) $result['avg_amount'] : 0.0,
        ];
    }

    /**
     * Montant moyen des inscriptions pour un événement.
     */
    public function getEventAvgAmount(\App\Entity\Event $event): float
    {
        $result = $this->createQueryBuilder('r')
            ->select('AVG(r.amount)')
            ->where('r.event = :event')
            ->setParameter('event', $event)
            ->getQuery()
            ->getSingleScalarResult();
        return $result !== null ? (float) $result : 0.0;
    }
}
