<?php

namespace App\Controller\Admin;

use App\Entity\WasteCollection;
use App\Entity\User;
use App\Entity\Donation;
use App\Entity\Transaction;
use App\Repository\WasteCollectionRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/admin")
 */
class DashboardController extends AbstractController
{
    /**
     * @Route("/", name="admin_dashboard")
     */
    public function index(WasteCollectionRepository $wasteRepo, UserRepository $userRepo): Response
    {
        $stats = [
            'total_collections' => $wasteRepo->count([]),
            'pending_collections' => $wasteRepo->count(['status' => 'pending']),
            'completed_collections' => $wasteRepo->count(['status' => 'completed']),
            'total_users' => $userRepo->count([]),
            'collectors' => $userRepo->count(['userType' => 'collector']),
            'buyers' => $userRepo->count(['userType' => 'buyer']),
        ];

        $recentCollections = $wasteRepo->findBy([], ['createdAt' => 'DESC'], 10);

        return $this->render('admin/dashboard/index.html.twig', [
            'stats' => $stats,
            'recent_collections' => $recentCollections,
        ]);
    }

    /**
     * @Route("/collections", name="admin_collections")
     */
    public function collections(WasteCollectionRepository $wasteRepo): Response
    {
        $collections = $wasteRepo->findBy([], ['createdAt' => 'DESC']);

        return $this->render('admin/collections/index.html.twig', [
            'collections' => $collections,
        ]);
    }

    /**
     * @Route("/collection/{id}/status/{status}", name="admin_collection_update_status")
     */
    public function updateCollectionStatus(WasteCollection $collection, string $status): Response
    {
        $entityManager = $this->getDoctrine()->getManager();
        $allowedStatuses = ['pending', 'in_progress', 'completed', 'cancelled'];

        if (in_array($status, $allowedStatuses)) {
            $collection->setStatus($status);
            $collection->setUpdatedAt(new \DateTime());
            $entityManager->flush();

            $this->addFlash('success', "Statut de la collecte #{$collection->getId()} mis à jour: $status");
        }

        return $this->redirectToRoute('admin_collections');
    }
}