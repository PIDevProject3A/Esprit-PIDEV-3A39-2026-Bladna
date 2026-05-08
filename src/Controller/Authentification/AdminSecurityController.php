<?php

namespace App\Controller\Authentification;

use App\Entity\AdminAccount;
use App\Enum\AdminType;
use App\Repository\AdminAccountRepository;
use App\Repository\ForumTopicRepository;
use App\Repository\ForumResponseRepository;
use App\Repository\DonationRepository;
use App\Repository\UserRepository;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class AdminSecurityController extends AbstractController
{
    public function __construct(
        private JWTTokenManagerInterface $jwtManager,
        private LoggerInterface $logger,
    ) {
    }

    #[Route('/admin/login', name: 'app_admin_login', methods: ['GET', 'POST'])]
    public function login(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        AdminAccountRepository $adminRepository,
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

            $this->logger->info('Admin login attempt for username: {username}', ['username' => $username]);
            $admin = $adminRepository->findOneBy(['email' => $username]);

            if ($admin && $passwordHasher->isPasswordValid($admin, $password)) {
                $this->logger->info('Admin login successful for username: {username}', ['username' => $username]);
                $token = $this->jwtManager->create($admin);

                $targetRoute = ($admin->getAdminType() === AdminType::EVENT_MANAGER)
                    ? 'app_event_index'
                    : 'app_admin_dashboard';

                $response = $this->redirectToRoute($targetRoute);
                $response->headers->setCookie(
                    Cookie::create('BEARER')
                        ->withValue($token)
                        ->withExpires(time() + 3600)
                        ->withPath('/')
                        ->withHttpOnly(true)
                        ->withSameSite('lax')
                );

                return $response;
            }

            if (!$admin) {
                $this->logger->warning('Admin user not found for username: {username}', ['username' => $username]);
            } else {
                $this->logger->warning('Invalid admin password for username: {username}', ['username' => $username]);
            }

            $error = 'Invalid credentials.';
        }

        return $this->render('Authentification/security/admin_login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/admin/logout', name: 'app_admin_logout')]
    public function logout(): Response
    {
        $response = $this->redirectToRoute('app_home');
        $response->headers->clearCookie('BEARER', '/');
        return $response;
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
