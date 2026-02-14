<?php

namespace App\Controller\Authentification;

use App\Repository\UserRepository;
use App\Service\AzureEmailService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class ForgotPasswordController extends AbstractController
{
    public function __construct(
        private UserRepository $userRepository,
        private EntityManagerInterface $entityManager,
        private AzureEmailService $emailService,
        private string $azureEmailSender
    ) {
    }

    #[Route('/forgot-password', name: 'app_forgot_password')]
    public function request(Request $request): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_dashboard');
        }

        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            
            if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->addFlash('error', 'Please enter a valid email address.');
                return $this->redirectToRoute('app_forgot_password');
            }

            $user = $this->userRepository->findOneByEmail($email);
            
            // Always show success message to prevent email enumeration
            $this->addFlash('success', 'If an account exists with this email, you will receive a password reset link shortly.');

            if ($user) {
                // Generate secure token
                $token = bin2hex(random_bytes(32));
                $expiresAt = new \DateTime('+1 hour');

                $user->setResetToken($token);
                $user->setResetTokenExpiresAt($expiresAt);
                $this->entityManager->flush();

                // Generate reset URL
                $resetUrl = $this->generateUrl('app_reset_password', [
                    'token' => $token
                ], UrlGeneratorInterface::ABSOLUTE_URL);

                // Send email
                $this->emailService->sendPasswordResetEmail(
                    $user->getEmail(),
                    $resetUrl,
                    $this->azureEmailSender
                );
            }

            return $this->redirectToRoute('app_forgot_password');
        }

        return $this->render('Authentification/security/forgot_password.html.twig');
    }

    #[Route('/reset-password/{token}', name: 'app_reset_password')]
    public function reset(Request $request, string $token, UserPasswordHasherInterface $passwordHasher): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_dashboard');
        }

        // Find user by token
        $user = $this->userRepository->findOneBy(['resetToken' => $token]);

        if (!$user) {
            $this->addFlash('error', 'Invalid or expired password reset link.');
            return $this->redirectToRoute('app_forgot_password');
        }

        // Check if token is expired
        if ($user->getResetTokenExpiresAt() < new \DateTime()) {
            $user->setResetToken(null);
            $user->setResetTokenExpiresAt(null);
            $this->entityManager->flush();

            $this->addFlash('error', 'This password reset link has expired. Please request a new one.');
            return $this->redirectToRoute('app_forgot_password');
        }

        if ($request->isMethod('POST')) {
            $password = $request->request->get('password');
            $confirmPassword = $request->request->get('confirm_password');

            if (!$password || strlen($password) < 8) {
                $this->addFlash('error', 'Password must be at least 8 characters long.');
                return $this->render('Authentification/security/reset_password.html.twig', [
                    'token' => $token
                ]);
            }

            if ($password !== $confirmPassword) {
                $this->addFlash('error', 'Passwords do not match.');
                return $this->render('Authentification/security/reset_password.html.twig', [
                    'token' => $token
                ]);
            }

            // Hash and set new password
            $hashedPassword = $passwordHasher->hashPassword($user, $password);
            $user->setPassword($hashedPassword);

            // Clear reset token
            $user->setResetToken(null);
            $user->setResetTokenExpiresAt(null);

            $this->entityManager->flush();

            $this->addFlash('success', 'Your password has been reset successfully. You can now log in.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('Authentification/security/reset_password.html.twig', [
            'token' => $token
        ]);
    }
}
