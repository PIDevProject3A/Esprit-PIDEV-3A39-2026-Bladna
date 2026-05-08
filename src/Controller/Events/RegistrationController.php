<?php

namespace App\Controller\Events;

use App\Entity\Event;
use App\Entity\Registration;
use App\Enum\PaymentMethod;
use App\Form\RegistrationType;
use App\Entity\FraudAlert;
use App\Repository\EventRepository;
use App\Repository\RegistrationRepository;
use App\Service\FraudDetectionService;
use App\Service\StripeCheckoutService;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/registration')]
class RegistrationController extends AbstractController
{
    #[Route('', name: 'app_registration_index', methods: ['GET'])]
    public function index(Request $request, RegistrationRepository $registrationRepository): Response
    {
        $user = $this->getUser();
        if (!$user instanceof \App\Entity\User) {
            return $this->redirectToRoute('app_event_index');
        }

        $eventName = $request->query->get('name', '');
        $paymentMethod = $request->query->get('payment_method', '');
        $registrations = $registrationRepository->findByUserWithFilters($user, $eventName, $paymentMethod);

        return $this->render('registration/index.html.twig', [
            'registrations' => $registrations,
            'filter_name' => $eventName,
            'filter_payment_method' => $paymentMethod,
        ]);
    }

    #[Route('/event/{id}/new', name: 'app_registration_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        Event $event,
        EntityManagerInterface $entityManager,
        RegistrationRepository $registrationRepository,
        StripeCheckoutService $stripeCheckout,
        FraudDetectionService $fraudDetection
    ): Response {
        $user = $this->getUser();
        if (!$user instanceof \App\Entity\User) {
            $this->addFlash('warning', 'You must be logged in to register for an event.');
            return $this->redirectToRoute('app_login');
        }

        if ($user->isRegistrationBlocked()) {
            $this->addFlash('danger', 'Your registration account is blocked. Please contact the administrator.');
            return $this->redirectToRoute('app_event_index');
        }

        if ($registrationRepository->userAlreadyRegistered($user, $event)) {
            $this->addFlash('warning', 'You are already registered for this event.');
            return $this->redirectToRoute('app_event_index');
        }

        $maxPlaces = $event->getMaxPlaces();
        if ($maxPlaces !== null) {
            $registeredCount = $registrationRepository->countByEvent($event);
            if ($registeredCount >= $maxPlaces) {
                $this->addFlash('danger', 'This event is full. No more places available.');
                return $this->redirectToRoute('app_event_index');
            }
        }

        $registration = new Registration();
        $registration->setUser($user);
        $registration->setEvent($event);
        $registration->setAmount($event->getBudget()); // Pre-fill amount with event budget
        $registration->setRegistrationDate(new \DateTime());

        $form = $this->createForm(RegistrationType::class, $registration);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($registration->getPaymentMethod() === PaymentMethod::CREDIT_CARD) {
                $amountTnd = (float) $registration->getAmount();
                if ($amountTnd <= 0) {
                    $this->addFlash('danger', 'Amount must be greater than 0 for card payment.');
                    return $this->render('registration/new.html.twig', [
                        'registration' => $registration,
                        'event' => $event,
                        'form' => $form,
                    ]);
                }
                $fraudResult = $fraudDetection->checkRegistration($registration);
                if ($fraudResult['is_suspicious']) {
                    if (!empty($fraudResult['block_user'])) {
                        $user->setRegistrationBlocked(true);
                        $alert = new FraudAlert();
                        $alert->setUser($user);
                        $alert->setReason($fraudResult['reason'] ?? 'Too many registrations in the last hour');
                        $alert->setBlockedAt(new \DateTime());
                        $entityManager->persist($alert);
                        $entityManager->flush();
                    }
                    $this->addFlash('danger', 'This registration was flagged by our fraud detection system. ' . ($fraudResult['reason'] ?? '') . ' Please contact support if you believe this is an error.');
                    return $this->render('registration/new.html.twig', [
                        'registration' => $registration,
                        'event' => $event,
                        'form' => $form,
                    ]);
                }
                $baseUrl = $request->getSchemeAndHttpHost();
                $successUrl = $baseUrl . $this->generateUrl('app_registration_stripe_success');
                $cancelUrl = $baseUrl . $this->generateUrl('app_registration_stripe_cancel');

                $result = $stripeCheckout->createRegistrationCheckout(
                    $event->getId(),
                    $event->getName(),
                    $user->getId(),
                    $amountTnd,
                    $successUrl,
                    $cancelUrl
                );

                if ($result['url'] !== null) {
                    return $this->redirect($result['url']);
                }
                $errorMsg = $result['error'] ?? 'Unknown error';
                $this->addFlash('danger', 'Unable to create payment session: ' . $errorMsg . ' Please try again or use Cash.');
                return $this->render('registration/new.html.twig', [
                    'registration' => $registration,
                    'event' => $event,
                    'form' => $form,
                ]);
            }

            $fraudResult = $fraudDetection->checkRegistration($registration);
            if ($fraudResult['is_suspicious']) {
                if (!empty($fraudResult['block_user'])) {
                    $user->setRegistrationBlocked(true);
                    $alert = new FraudAlert();
                    $alert->setUser($user);
                    $alert->setReason($fraudResult['reason'] ?? 'Too many registrations in the last hour');
                    $alert->setBlockedAt(new \DateTime());
                    $entityManager->persist($alert);
                    $entityManager->flush();
                }
                $this->addFlash('danger', 'This registration was flagged by our fraud detection system. ' . ($fraudResult['reason'] ?? '') . ' Please contact support if you believe this is an error.');
                return $this->render('registration/new.html.twig', [
                    'registration' => $registration,
                    'event' => $event,
                    'form' => $form,
                ]);
            }

            $registration->setRegistrationDate(new \DateTime());
            $entityManager->persist($registration);
            $entityManager->flush();
            $this->addFlash('success', 'Event registration saved successfully.');
            return $this->redirectToRoute('app_registration_index');
        }

        return $this->render('registration/new.html.twig', [
            'registration' => $registration,
            'event' => $event,
            'form' => $form,
        ]);
    }

    #[Route('/stripe/success', name: 'app_registration_stripe_success', methods: ['GET'])]
    public function stripeSuccess(
        Request $request,
        StripeCheckoutService $stripeCheckout,
        EventRepository $eventRepository,
        RegistrationRepository $registrationRepository,
        EntityManagerInterface $entityManager,
        FraudDetectionService $fraudDetection
    ): Response {
        $user = $this->getUser();
        if (!$user instanceof \App\Entity\User) {
            return $this->redirectToRoute('app_login');
        }

        $sessionId = $request->query->get('session_id');
        if (!$sessionId) {
            $this->addFlash('danger', 'Invalid payment session.');
            return $this->redirectToRoute('app_registration_index');
        }

        $session = $stripeCheckout->getSession($sessionId);
        if (!$stripeCheckout->isPaymentComplete($session)) {
            $this->addFlash('danger', 'Payment was not completed.');
            return $this->redirectToRoute('app_registration_index');
        }

        $metadata = $session->metadata?->toArray() ?? [];
        $eventId = (int) ($metadata['event_id'] ?? 0);
        $userId = (int) ($metadata['user_id'] ?? 0);
        $amountTnd = (string) ($metadata['amount_tnd'] ?? '0');

        if ($userId !== $user->getId()) {
            $this->addFlash('danger', 'This payment does not belong to you.');
            return $this->redirectToRoute('app_registration_index');
        }

        $event = $eventRepository->find($eventId);
        if (!$event instanceof Event) {
            $this->addFlash('danger', 'Event not found.');
            return $this->redirectToRoute('app_registration_index');
        }

        if ($registrationRepository->userAlreadyRegistered($user, $event)) {
            $this->addFlash('info', 'You are already registered for this event.');
            return $this->redirectToRoute('app_registration_index');
        }

        $registration = new Registration();
        $registration->setUser($user);
        $registration->setEvent($event);
        $registration->setAmount($amountTnd);
        $registration->setPaymentMethod(PaymentMethod::CREDIT_CARD);
        $registration->setRegistrationDate(new \DateTime());

        $fraudResult = $fraudDetection->checkRegistration($registration);
        if ($fraudResult['is_suspicious']) {
            if (!empty($fraudResult['block_user'])) {
                $user->setRegistrationBlocked(true);
                $alert = new FraudAlert();
                $alert->setUser($user);
                $alert->setReason($fraudResult['reason'] ?? 'Registration flagged by fraud detection');
                $alert->setBlockedAt(new \DateTime());
                $entityManager->persist($alert);
                $entityManager->flush();
            }
            $this->addFlash('danger', 'Your payment was processed but the registration was flagged by our fraud detection system. Our team will review it. Please contact support.');
            return $this->redirectToRoute('app_registration_index');
        }

        $entityManager->persist($registration);
        $entityManager->flush();

        $this->addFlash('success', 'Payment successful. Event registration saved.');
        return $this->redirectToRoute('app_registration_index');
    }

    #[Route('/stripe/cancel', name: 'app_registration_stripe_cancel', methods: ['GET'])]
    public function stripeCancel(Request $request): Response
    {
        $this->addFlash('info', 'Payment was cancelled.');
        return $this->redirectToRoute('app_event_index');
    }

    #[Route('/{id}/edit', name: 'app_registration_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Registration $registration, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if (!$user instanceof \App\Entity\User || $registration->getUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        try {
            $event = $registration->getEvent();
        } catch (\Doctrine\ORM\EntityNotFoundException $e) {
            $this->addFlash('warning', 'This registration refers to an event that no longer exists.');
            return $this->redirectToRoute('app_registration_index');
        }

        $form = $this->createForm(RegistrationType::class, $registration);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Registration updated successfully.');
            return $this->redirectToRoute('app_registration_index');
        }

        return $this->render('registration/edit.html.twig', [
            'registration' => $registration,
            'event' => $event,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/pdf', name: 'app_registration_pdf', methods: ['GET'])]
    public function pdf(Registration $registration): Response
    {
        $user = $this->getUser();
        if (!$user instanceof \App\Entity\User || $registration->getUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        try {
            $event = $registration->getEvent();
        } catch (\Doctrine\ORM\EntityNotFoundException $e) {
            $this->addFlash('warning', 'This registration refers to an event that no longer exists.');
            return $this->redirectToRoute('app_registration_index');
        }

        $registredUser = $registration->getUser();
        $userName = trim(($registredUser->getFirstName() ?? '') . ' ' . ($registredUser->getLastName() ?? ''));
        $userEmail = $registredUser->getEmail() ?? '';

        $html = $this->renderView('registration/receipt_pdf.html.twig', [
            'registration' => $registration,
            'userName' => $userName ?: '—',
            'userEmail' => $userEmail ?: '—',
        ]);

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'receipt-registration-' . $registration->getId() . '.pdf';

        return new Response($dompdf->output(), Response::HTTP_OK, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    #[Route('/{id}', name: 'app_registration_show', methods: ['GET'])]
    public function show(Registration $registration): Response
    {
        $user = $this->getUser();
        if (!$user instanceof \App\Entity\User || $registration->getUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        try {
            $registration->getEvent()->getId();
        } catch (\Doctrine\ORM\EntityNotFoundException $e) {
            $this->addFlash('warning', 'This registration refers to an event that no longer exists.');
            return $this->redirectToRoute('app_registration_index');
        }

        return $this->render('registration/show.html.twig', [
            'registration' => $registration,
        ]);
    }

    #[Route('/{id}', name: 'app_registration_delete', methods: ['POST'])]
    public function delete(Request $request, Registration $registration, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if (!$user instanceof \App\Entity\User || $registration->getUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('delete_registration_' . $registration->getId(), $request->request->get('_token'))) {
            $entityManager->remove($registration);
            $entityManager->flush();
            $this->addFlash('success', 'Registration cancelled.');
        }

        return $this->redirectToRoute('app_registration_index');
    }
}
