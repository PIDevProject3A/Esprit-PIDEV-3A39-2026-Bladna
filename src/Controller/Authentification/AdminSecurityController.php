<?php

namespace App\Controller\Authentification;

use App\Entity\AdminAccount;
use App\Enum\AdminType;
use App\Repository\AdminAccountRepository;
use App\Repository\ForumTopicRepository;
use App\Repository\ForumResponseRepository;
use App\Repository\DonationRepository;
use App\Repository\UserRepository;
use App\Repository\EventRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class AdminSecurityController extends AbstractController
{
    #[Route('/admin/login', name: 'app_admin_login', methods: ['GET', 'POST'])]
    public function login(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        AdminAccountRepository $adminRepository,
        Security $security,
        EventRepository $eventRepository,
    ): Response {
        $user = $this->getUser();
        if ($user instanceof AdminAccount) {
            if ($user->getAdminType() === AdminType::EVENT_MANAGER) {
                return $this->redirectToRoute('app_event_index');
            }
            return $this->redirectToRoute('app_admin_dashboard');
        }

        $error = null;
        $lastUsername = '';

        if ($request->isMethod('POST')) {
            $username = $request->request->get('_username', '');
            $password = $request->request->get('_password', '');
            $lastUsername = $username;

            $admin = $adminRepository->findOneBy(['email' => $username]);

            if ($admin && $passwordHasher->isPasswordValid($admin, $password)) {
                // Connecter l'utilisateur officiellement dans Symfony
                $security->login($admin, 'App\Security\AppCustomAuthenticator', 'main');

                if ($admin->getAdminType() === AdminType::EVENT_MANAGER) {
                    return $this->redirectToRoute('app_event_index');
                }

                return $this->redirectToRoute('app_admin_dashboard');
            }

            $error = 'Invalid credentials.';
        }

        return $this->render('Authentification/security/admin_login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/admin/logout', name: 'app_admin_logout')]
    public function logout(Security $security): Response
    {
        $security->logout(false);
        return $this->redirectToRoute('app_home');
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
