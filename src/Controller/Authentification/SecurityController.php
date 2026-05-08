<?php

namespace App\Controller\Authentification;

use App\Entity\User;
use App\Form\Authentification\LoginFormType;
use App\Form\Authentification\RegistrationFormType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class SecurityController extends AbstractController
{
    public function __construct(
        private JWTTokenManagerInterface $jwtManager,
        private LoggerInterface $logger,
    ) {
    }

    #[Route('/login', name: 'app_login', methods: ['GET', 'POST'])]
    public function login(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        UserRepository $userRepository,
    ): Response {
        // If already authenticated via JWT cookie, redirect
        if ($this->getUser()) {
            if ($this->isGranted('ROLE_ADMIN_EVENT_MANAGER')) {
                return $this->redirectToRoute('app_event_index');
            }
            if ($this->isGranted('ROLE_ADMIN')) {
                return $this->redirectToRoute('app_admin_dashboard');
            }
            return $this->redirectToRoute('app_dashboard');
        }

        $error = null;
        $lastUsername = '';

        $form = $this->createForm(LoginFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $email = $form->get('email')->getData();
            $password = $form->get('password')->getData();
            $lastUsername = $email;

            try {
                $this->logger->info('Login attempt for email: {email}', ['email' => $email]);
                $user = $userRepository->findOneBy(['email' => $email]);

                if ($user) {
                    if ($passwordHasher->isPasswordValid($user, $password)) {
                        $this->logger->info('Login successful for user: {email}', ['email' => $email]);
                        $token = $this->jwtManager->create($user);

                        $response = $this->redirectToRoute('app_dashboard');
                        $response->headers->setCookie(
                            Cookie::create('BEARER')
                                ->withValue($token)
                                ->withExpires(time() + 3600)
                                ->withPath('/')
                                ->withHttpOnly(true)
                                ->withSameSite('lax')
                        );

                        return $response;
                    } else {
                        $this->logger->warning('Invalid password for user: {email}', ['email' => $email]);
                    }
                } else {
                    $this->logger->warning('User not found for email: {email}', ['email' => $email]);
                }

                $error = 'Invalid credentials.';
            } catch (\Exception $e) {
                $this->logger->error('Login error: {message}', ['message' => $e->getMessage()]);
                $error = 'Invalid credentials.';
            }
        } elseif ($form->isSubmitted()) {
            // Form has errors (including reCAPTCHA validation)
            $lastUsername = $form->get('email')->getData() ?? '';
        }

        return $this->render('Authentification/security/login.html.twig', [
            'loginForm' => $form,
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): Response
    {
        $response = $this->redirectToRoute('app_home');
        $response->headers->clearCookie('BEARER', '/');
        return $response;
    }

    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager,
    ): Response {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_dashboard');
        }

        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $hashedPassword = $passwordHasher->hashPassword(
                $user,
                $form->get('plainPassword')->getData()
            );
            $user->setPassword($hashedPassword);

            $entityManager->persist($user);
            $entityManager->flush();

            // Auto-login via JWT cookie
            $token = $this->jwtManager->create($user);
            $response = $this->redirectToRoute('app_dashboard');
            $response->headers->setCookie(
                Cookie::create('BEARER')
                    ->withValue($token)
                    ->withExpires(time() + 3600)
                    ->withPath('/')
                    ->withHttpOnly(true)
                    ->withSameSite('lax')
            );

            $this->addFlash('success', 'Your account has been created! Welcome to Bladna.');

            return $response;
        }

        return $this->render('Authentification/security/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }
}
