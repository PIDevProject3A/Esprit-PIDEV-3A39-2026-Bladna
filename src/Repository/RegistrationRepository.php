<?php

namespace App\Repository;

use App\Entity\Registration;
use App\Enum\PaymentMethod;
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
    public function findByUser($user, array $orderBy = ['registrationDate' => 'DESC']): array
    {
        return $this->findBy(['user' => $user], $orderBy);
    }

    /**
     * Returns registrations for the user where the event still exists (excludes orphan registrations).
     *
     * @return Registration[]
     */
    public function findByUserWithExistingEvent($user): array
    {
        return $this->createQueryBuilder('r')
            ->innerJoin('r.event', 'e')
            ->where('r.user = :user')
            ->setParameter('user', $user)
            ->orderBy('r.registrationDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche et filtre les inscriptions de l'utilisateur par nom d'événement et/ou mode de paiement.
     *
     * @return Registration[]
     */
    public function findByUserWithFilters($user, ?string $eventName = null, ?string $paymentMethod = null): array
    {
        $qb = $this->createQueryBuilder('r')
            ->innerJoin('r.event', 'e')
            ->where('r.user = :user')
            ->setParameter('user', $user)
            ->orderBy('r.registrationDate', 'DESC');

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
}
