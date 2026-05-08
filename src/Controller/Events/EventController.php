<?php

namespace App\Controller\Events;

use App\Entity\Event;
use App\Form\Event\EventType;
use App\Repository\EventRepository;
use App\Repository\RegistrationRepository;
use App\Service\CloudinaryService;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/event')]
class EventController extends AbstractController
{
    #[Route('', name: 'app_event_index', methods: ['GET'])]
    public function index(Request $request, EventRepository $eventRepository, RegistrationRepository $registrationRepository): Response
    {
        $user = $this->getUser();
        $userRegisteredEventIds = [];
        if ($user instanceof \App\Entity\User) {
            $registrations = $registrationRepository->findByUser($user);
            $userRegisteredEventIds = array_map(fn ($r) => $r->getEvent()->getId(), $registrations);
        }

        $location = $request->query->get('location', '');
        $status = $request->query->get('status', '');
        $events = $eventRepository->searchByLocationAndStatus($location, $status);

        $registrationCounts = [];
        foreach ($events as $event) {
            $registrationCounts[$event->getId()] = $registrationRepository->countByEvent($event);
        }

        // Dashboard au-dessus de la liste quand ?selected=id
        $selectedEvent = null;
        $selectedRegistrationCount = 0;
        $selectedChartLabels = [];
        $selectedChartReserved = [];
        $selectedChartCapacity = [];

        $selectedId = $request->query->getInt('selected', 0);
        if ($selectedId > 0) {
            $selectedEvent = $eventRepository->find($selectedId);
            if ($selectedEvent !== null) {
                $selectedRegistrationCount = $registrationRepository->countByEvent($selectedEvent);
                $maxPlaces = $selectedEvent->getMaxPlaces();

                $dailyRows = $registrationRepository->getDailyStatsForEvent($selectedEvent);
                if (!empty($dailyRows)) {
                    $firstDay = new \DateTime($dailyRows[0]['day']);
                    $previousDay = (clone $firstDay)->modify('-1 day')->format('Y-m-d');

                    $selectedChartLabels[] = $previousDay;
                    $selectedChartReserved[] = 0;
                    if ($maxPlaces !== null) {
                        $selectedChartCapacity[] = $maxPlaces;
                    }

                    $cumulative = 0;
                    foreach ($dailyRows as $row) {
                        $selectedChartLabels[] = $row['day'];
                        $cumulative += (int) $row['registrations'];
                        $selectedChartReserved[] = $cumulative;
                        if ($maxPlaces !== null) {
                            $selectedChartCapacity[] = $maxPlaces;
                        }
                    }
                }
            }
        }

        return $this->render('event/index.html.twig', [
            'events' => $events,
            'user_registered_event_ids' => $userRegisteredEventIds,
            'registration_counts' => $registrationCounts,
            'filter_location' => $location,
            'filter_status' => $status,
            'selected_event' => $selectedEvent,
            'selected_registration_count' => $selectedRegistrationCount,
            'selected_chart_labels' => $selectedChartLabels,
            'selected_chart_reserved' => $selectedChartReserved,
            'selected_chart_capacity' => $selectedChartCapacity,
        ]);
    }

    #[Route('/new', name: 'app_event_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, CloudinaryService $cloudinary): Response
    {
        // Environnement local : accès libre à la création d'événements
        $event = new Event();

        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            if ($user instanceof \App\Entity\User) {
                $event->setOrganizer($user);
            }

            $this->uploadEventPhotos($form, $event, $cloudinary);

            $entityManager->persist($event);
            $entityManager->flush();

            $this->addFlash('success', 'Event created successfully.');


            $request->getSession()->save();

            return $this->redirectToRoute('app_event_index');
        }

        return $this->render('event/new.html.twig', [
            'event' => $event,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/registrations', name: 'app_event_registrations', methods: ['GET'])]
    public function registrations(Event $event, RegistrationRepository $registrationRepository): Response
    {
        // Environnement local : accès libre à la liste des inscriptions

        $registrations = $registrationRepository->findByEvent($event);

        return $this->render('event/registrations.html.twig', [
            'event' => $event,
            'registrations' => $registrations,
        ]);
    }

    #[Route('/{id}/photos', name: 'app_event_photos', methods: ['GET'])]
    public function photos(Event $event): Response
    {
        $photos = $event->getPhotosArray();

        return $this->render('event/photos.html.twig', [
            'event' => $event,
            'photos' => $photos,
        ]);
    }

    #[Route('/{id}/photos/remove', name: 'app_event_photo_remove', methods: ['POST'])]
    public function removePhoto(Request $request, Event $event, EntityManagerInterface $entityManager): Response
    {
        // Environnement local : pas de restriction de rôle sur la suppression de photo

        if (!$this->isCsrfTokenValid('remove_photo_' . $event->getId(), $request->request->get('_token'))) {
            $this->addFlash('danger', 'Invalid security token.');
            return $this->redirectToRoute('app_event_photos', ['id' => $event->getId()]);
        }

        $index = $request->request->getInt('photo_index', -1);
        $photos = $event->getPhotosArray();
        if ($index >= 0 && $index < count($photos)) {
            array_splice($photos, $index, 1);
            $event->setPhotosFromArray($photos);
            $entityManager->flush();
            $this->addFlash('success', 'Photo removed.');
        }

        return $this->redirectToRoute('app_event_photos', ['id' => $event->getId()]);
    }

    #[Route('/{id}', name: 'app_event_show', methods: ['GET'])]
    public function show(Event $event, RegistrationRepository $registrationRepository): Response
    {
        $registrationCount = $registrationRepository->countByEvent($event);
        $user = $this->getUser();
        $isRegistered = $user instanceof \App\Entity\User
            && $registrationRepository->userAlreadyRegistered($user, $event);
        $maxPlaces = $event->getMaxPlaces();
        $isFull = $maxPlaces !== null && $registrationCount >= $maxPlaces;

        // Données pour la courbe d'évolution des places
        $dailyRows = $registrationRepository->getDailyStatsForEvent($event);

        $chartLabels = [];
        $chartReserved = [];
        $chartCapacity = [];

        if (!empty($dailyRows)) {
            // Ajouter un point de départ à 0 la veille du premier jour,
            // pour que Chart.js trace une vraie courbe (pas seulement un point).
            $firstDay = new \DateTime($dailyRows[0]['day']);
            $previousDay = (clone $firstDay)->modify('-1 day')->format('Y-m-d');

            $chartLabels[] = $previousDay;
            $chartReserved[] = 0;
            if ($maxPlaces !== null) {
                $chartCapacity[] = $maxPlaces;
            }

            // Puis les jours réels avec cumul des réservations
            $cumulative = 0;
            foreach ($dailyRows as $row) {
                $chartLabels[] = $row['day'];
                $cumulative += (int) $row['registrations'];
                $chartReserved[] = $cumulative;

                if ($maxPlaces !== null) {
                    $chartCapacity[] = $maxPlaces;
                }
            }
        }

        return $this->render('event/show.html.twig', [
            'event' => $event,
            'registration_count' => $registrationCount,
            'is_registered' => $isRegistered,
            'is_full' => $isFull,
            'max_places' => $maxPlaces,
            'chart_labels' => $chartLabels,
            'chart_reserved' => $chartReserved,
            'chart_capacity' => $chartCapacity,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_event_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Event $event, EntityManagerInterface $entityManager, CloudinaryService $cloudinary): Response
    {
        // Environnement local : accès libre à l'édition des événements
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->uploadEventPhotos($form, $event, $cloudinary);
            $entityManager->flush();

            $this->addFlash('success', 'Event updated successfully.');


            return $this->redirectToRoute('app_event_index');
        }

        return $this->render('event/edit.html.twig', [
            'event' => $event,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/export-pdf', name: 'app_event_export_pdf', methods: ['GET'])]
    public function exportPdf(Event $event): Response
    {
        // Configure Dompdf options
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);

        // Render the PDF template
        $html = $this->renderView('event/pdf/event_details.html.twig', [
            'event' => $event,
        ]);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Generate filename
        $filename = sprintf('event_%s_%s.pdf', 
            $event->getId(), 
            (new \DateTime())->format('Y-m-d')
        );

        // Return PDF as download response
        return new Response(
            $dompdf->output(),
            Response::HTTP_OK,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => sprintf('attachment; filename="%s"', $filename),
            ]
        );
    }

    #[Route('/{id}', name: 'app_event_delete', methods: ['POST'])]
    public function delete(Request $request, Event $event, EntityManagerInterface $entityManager): Response
    {
        // Environnement local : accès libre à la suppression des événements
        if ($this->isCsrfTokenValid('delete_event_' . $event->getId(), $request->request->get('_token'))) {
            $entityManager->remove($event);
            $entityManager->flush();

            $this->addFlash('success', 'Event deleted successfully.');
        }

        return $this->redirectToRoute('app_event_index');
    }

    private function uploadEventPhotos(\Symfony\Component\Form\FormInterface $form, Event $event, CloudinaryService $cloudinary): void
    {
        $photoFiles = $form->get('photoFiles')->getData();
        if (!$photoFiles || !is_array($photoFiles)) {
            return;
        }
        $urls = $event->getPhotosArray();
        foreach ($photoFiles as $file) {
            if ($file instanceof \Symfony\Component\HttpFoundation\File\UploadedFile && $file->isValid()) {
                $url = $cloudinary->upload($file, 'events');
                if ($url !== null) {
                    $urls[] = $url;
                }
            }
        }
        if ($urls !== $event->getPhotosArray()) {
            $event->setPhotosFromArray($urls);
        }
    }
}

