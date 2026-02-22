<?php

namespace App\Controller\Authentification;

use App\Entity\AdminAccount;
use App\Enum\AdminType;
use App\Repository\ForumTopicRepository;
use App\Repository\ForumResponseRepository;
use App\Repository\DonationRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class AdminSecurityController extends AbstractController
{
    #[Route('/admin/login', name: 'app_admin_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Si déjà connecté en admin : responsable évènement → liste des évènements, sinon → dashboard admin
        $user = $this->getUser();
        if ($user instanceof AdminAccount) {
            if ($user->getAdminType() === AdminType::EVENT_MANAGER) {
                return $this->redirectToRoute('app_event_index');
            }
            return $this->redirectToRoute('app_admin_dashboard');
        }

        // Get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();

        // Last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('Authentification/security/admin_login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/admin/logout', name: 'app_admin_logout')]
    public function logout(): void
    {
        // This method can be blank - it will be intercepted by the logout key on your firewall
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    #[Route('/admin/dashboard', name: 'app_admin_dashboard')]
    public function dashboard(
        ForumTopicRepository $topicRepository,
        ForumResponseRepository $responseRepository,
        DonationRepository $donationRepository,
        UserRepository $userRepository,
        \App\Repository\FraudAlertRepository $fraudAlertRepository
    ): Response {
        // L'event manager ne voit que la liste des évènements, pas le dashboard admin
        $user = $this->getUser();
        if ($user instanceof AdminAccount && $user->getAdminType() === AdminType::EVENT_MANAGER) {
            return $this->redirectToRoute('app_event_index');
        }

        // Forum stats
        $pendingTopics = count($topicRepository->findPendingTopics());
        $pendingResponses = count($responseRepository->findPendingResponses());

        // Donation stats
        $pendingDonations = count($donationRepository->findByTransactionStatus('Pending'));
        $totalDonations = $donationRepository->count([]);
        $totalDonationAmount = $donationRepository->getTotalDonationAmount();

        // User stats
        $totalUsers = $userRepository->count([]);

        // Fraud alerts (blocked registrations)
        $blockedRegistrationsCount = $fraudAlertRepository->countUnresolved();

        return $this->render('Authentification/admin/dashboard.html.twig', [
            'pendingTopics' => $pendingTopics,
            'pendingResponses' => $pendingResponses,
            'pendingDonations' => $pendingDonations,
            'totalDonations' => $totalDonations,
            'totalDonationAmount' => $totalDonationAmount,
            'totalUsers' => $totalUsers,
            'blockedRegistrationsCount' => $blockedRegistrationsCount,
        ]);
    }
}
