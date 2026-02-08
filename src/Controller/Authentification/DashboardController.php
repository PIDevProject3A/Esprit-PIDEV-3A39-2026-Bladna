<?php

namespace App\Controller\Authentification;

use App\Entity\AdminAccount;
use App\Entity\User;
use App\Repository\DonationRepository;
use App\Repository\ForumTopicRepository;
use App\Repository\ForumResponseRepository;
use App\Repository\GpsMapRepository;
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
        DonationRepository $donationRepository,
        ForumTopicRepository $forumTopicRepository,
        ForumResponseRepository $forumResponseRepository,
        GpsMapRepository $gpsMapRepository
    ): Response {
        $user = $this->getUser();

        $userTypeLabel = $user instanceof User
            ? $user->getUserType()->value
            : ($user instanceof AdminAccount ? $user->getAdminType()->value : 'User');

        $wasteCollections = 0;
        $recyclingBuyers = 0;
        $donations = 0;
        $gpsLocations = 0;
        $recentCollections = [];
        $recentDonations = [];
        $forumTopics = 0;
        $forumResponses = 0;

        if ($user instanceof User) {
            $wasteCollections = $wasteCollectionRepository->count(['collector' => $user]);
            $recyclingBuyers = $recyclingBuyerRepository->count(['user' => $user]);
            $donations = $donationRepository->count(['user' => $user]);
            $gpsLocations = $gpsMapRepository->count(['user' => $user]);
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
            $forumTopics = count($forumTopicRepository->findByAuthor($user));
            $forumResponses = count($forumResponseRepository->findByAuthor($user));
        }

        return $this->render('Authentification/dashboard.html.twig', [
            'userTypeLabel' => $userTypeLabel,
            'wasteCollections' => $wasteCollections,
            'recyclingBuyers' => $recyclingBuyers,
            'donations' => $donations,
            'gpsLocations' => $gpsLocations,
            'recentCollections' => $recentCollections,
            'recentDonations' => $recentDonations,
            'forumTopics' => $forumTopics,
            'forumResponses' => $forumResponses,
        ]);
    }
}
