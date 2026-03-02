<?php

namespace App\Controller\Authentification;

use App\Entity\GpsMap;
use App\Form\Authentification\GpsMapType;
use App\Repository\GpsMapRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/gps')]
class GpsMapController extends AbstractController
{
    #[Route('/', name: 'app_gps_map_index', methods: ['GET'])]
    public function index(GpsMapRepository $gpsMapRepository): Response
    {
        $user = $this->getUser();
        // Add limit to prevent performance issues with ORDER BY
        $gpsMaps = $gpsMapRepository->findBy(['user' => $user], ['id' => 'DESC'], 100);

        return $this->render('Authentification/gps_map/index.html.twig', [
            'gps_maps' => $gpsMaps,
        ]);
    }

    #[Route('/new', name: 'app_gps_map_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $gpsMap = new GpsMap();
        $form = $this->createForm(GpsMapType::class, $gpsMap);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $gpsMap->setUser($this->getUser());
                $entityManager->persist($gpsMap);
                $entityManager->flush();

                $this->addFlash('success', 'GPS location added successfully!');

                return $this->redirectToRoute('app_gps_map_index', [], Response::HTTP_SEE_OTHER);
            } else {
                // Log form errors for debugging
                foreach ($form->getErrors(true) as $error) {
                    $this->addFlash('danger', $error->getMessage());
                }
            }
        }

        return $this->render('Authentification/gps_map/new.html.twig', [
            'gps_map' => $gpsMap,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_gps_map_show', methods: ['GET'])]
    public function show(GpsMap $gpsMap): Response
    {
        if ($gpsMap->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You cannot view this GPS location.');
        }

        return $this->render('Authentification/gps_map/show.html.twig', [
            'gps_map' => $gpsMap,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_gps_map_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, GpsMap $gpsMap, EntityManagerInterface $entityManager): Response
    {
        if ($gpsMap->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You cannot edit this GPS location.');
        }

        $form = $this->createForm(GpsMapType::class, $gpsMap);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'GPS location updated successfully!');

            return $this->redirectToRoute('app_gps_map_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('Authentification/gps_map/edit.html.twig', [
            'gps_map' => $gpsMap,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_gps_map_delete', methods: ['POST'])]
    public function delete(Request $request, GpsMap $gpsMap, EntityManagerInterface $entityManager): Response
    {
        if ($gpsMap->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You cannot delete this GPS location.');
        }

        if ($this->isCsrfTokenValid('delete'.$gpsMap->getId(), $request->request->get('_token'))) {
            $entityManager->remove($gpsMap);
            $entityManager->flush();

            $this->addFlash('success', 'GPS location deleted successfully!');
        }

        return $this->redirectToRoute('app_gps_map_index', [], Response::HTTP_SEE_OTHER);
    }
}
