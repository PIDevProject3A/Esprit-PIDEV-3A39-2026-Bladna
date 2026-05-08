<?php

namespace App\Controller\Authentification;

use App\Repository\WasteCollectionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/waste-collection/statistics')]
class WasteCollectionStatisticsController extends AbstractController
{
    #[Route('', name: 'app_waste_collection_statistics', methods: ['GET'])]
    public function index(Request $request, WasteCollectionRepository $wasteCollectionRepository): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $typeStats = $wasteCollectionRepository->getStatsByType($user->getId());
        $dateStats = $wasteCollectionRepository->getStatsByDate($user->getId());

        // Prepare data for Chart.js
        $typeLabels = [];
        $typeData = [];
        foreach ($typeStats as $stat) {
            $type = $stat['wasteType'];
            // If it's a string, try to get the label from the Enum
            if (is_string($type)) {
                $enumCase = \App\Enum\WasteType::tryFrom($type);
                $label = $enumCase ? $enumCase->getLabel() : ucfirst($type);
            } else {
                $label = $type->getLabel();
            }
            
            $typeLabels[] = $label;
            $typeData[] = (float)$stat['totalQuantity'];
        }

        $dateLabels = [];
        $dateData = [];
        foreach ($dateStats as $stat) {
            $dateLabels[] = $stat['date'];
            $dateData[] = (int)$stat['count'];
        }

        return $this->render('waste_collection/statistics.html.twig', [
            'typeLabels' => json_encode($typeLabels),
            'typeData' => json_encode($typeData),
            'dateLabels' => json_encode($dateLabels),
            'dateData' => json_encode($dateData),
        ]);
    }
}
