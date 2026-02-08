<?php

namespace App\Controller\Events;

use App\Entity\Event;
use App\Entity\Registration;
use App\Form\RegistrationType;
use App\Repository\RegistrationRepository;
use Doctrine\ORM\EntityManagerInterface;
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
    public function new(Request $request, Event $event, EntityManagerInterface $entityManager, RegistrationRepository $registrationRepository): Response
    {
        $user = $this->getUser();
        if (!$user instanceof \App\Entity\User) {
            $this->addFlash('warning', 'You must be logged in to register for an event.');
            return $this->redirectToRoute('app_login');
        }

        if ($registrationRepository->userAlreadyRegistered($user, $event)) {
            $this->addFlash('warning', 'You are already registered for this event.');
            return $this->redirectToRoute('app_event_index');
        }

        $registration = new Registration();
        $registration->setUser($user);
        $registration->setEvent($event);
        $registration->setRegistrationDate(new \DateTime());

        $form = $this->createForm(RegistrationType::class, $registration);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($registration->getPaymentMethod() === \App\Enum\PaymentMethod::CREDIT_CARD) {
                $cardNumber = trim((string) $form->get('cardNumber')->getData());
                $cardExpiry = trim((string) $form->get('cardExpiry')->getData());
                $cardCvc = trim((string) $form->get('cardCvc')->getData());
                $postalCode = trim((string) $registration->getBillingPostalCode() ?? '');
                if ($cardNumber === '' || $cardExpiry === '' || $cardCvc === '' || $postalCode === '') {
                    $this->addFlash('danger', 'You must fill in all fields: card number, MM/AA, CVC and postal code.');
                    return $this->render('registration/new.html.twig', [
                        'registration' => $registration,
                        'event' => $event,
                        'form' => $form,
                    ]);
                }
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
