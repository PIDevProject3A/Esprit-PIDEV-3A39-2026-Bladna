<?php

namespace App\Controller\Authentification;

use App\Entity\AdminAccount;
use App\Entity\User;
use App\Repository\DonationRepository;
use App\Repository\RecyclingBuyerRepository;
use App\Repository\WasteCollectionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(
        WasteCollectionRepository $wasteCollectionRepository,
        RecyclingBuyerRepository $recyclingBuyerRepository,
        DonationRepository $donationRepository
    ): Response {
        $user = $this->getUser();

        $userTypeLabel = $user instanceof User
            ? $user->getUserType()->value
            : ($user instanceof AdminAccount ? $user->getAdminType()->value : 'User');

        $wasteCollections = 0;
        $recyclingBuyers = 0;
        $donations = 0;
        $recentCollections = [];
        $recentDonations = [];

        if ($user instanceof User) {
            $wasteCollections = $wasteCollectionRepository->count(['collector' => $user]);
            $recyclingBuyers = $recyclingBuyerRepository->count(['user' => $user]);
            $donations = $donationRepository->count(['user' => $user]);
            $recentCollections = $wasteCollectionRepository->findBy(
                ['collector' => $user],
                ['collectionDate' => 'DESC'],
                5
            );
            $recentDonations = $donationRepository->findBy(
                ['user' => $user],
                ['donationDate' => 'DESC'],
                5
            );
        }

        return $this->render('Authentification/dashboard.html.twig', [
            'userTypeLabel' => $userTypeLabel,
            'wasteCollections' => $wasteCollections,
            'recyclingBuyers' => $recyclingBuyers,
            'donations' => $donations,
            'recentCollections' => $recentCollections,
            'recentDonations' => $recentDonations,
        ]);
    }
}
