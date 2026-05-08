<?php

namespace App\Controller\Authentification;

use App\Entity\User;
use App\Entity\WasteCollection;
use App\Enum\UserType;
use App\Enum\WasteType;
use App\Form\WasteCollectionType;
use App\Form\WasteCollectionFilterType;
use App\Repository\WasteCollectionRepository;
use App\Service\WasteImageClassifierService;
use App\Service\RecyclingAdviceService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/waste-collection')]
class WasteCollectionController extends AbstractController
{
    #[Route('', name: 'app_waste_collection_index', methods: ['GET'])]
    public function index(Request $request, WasteCollectionRepository $wasteCollectionRepository): Response
    {
        $form = $this->createForm(WasteCollectionFilterType::class);
        $form->handleRequest($request);

        $location = $request->query->get('location');
        $wasteType = $request->query->get('wasteType');
        $status = $request->query->get('status');

        $userId = $this->getUser() ? $this->getUser()->getId() : null;

        $wasteCollections = $wasteCollectionRepository->search(
            location: $location,
            wasteType: $wasteType,
            status: $status,
            userId: $userId
        );

        return $this->render('waste_collection/index.html.twig', [
            'waste_collections' => $wasteCollections,
            'filter_form' => $form->createView(),
        ]);
    }

    #[Route('/new', name: 'app_waste_collection_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, WasteImageClassifierService $classifier): Response
    {
        // Only Collectors can create waste collections
        $user = $this->getUser();
        if ($user instanceof User && $user->getUserType() !== UserType::COLLECTOR) {
            $this->addFlash('error', 'Only collectors can create waste collections.');
            return $this->redirectToRoute('app_dashboard');
        }

        $wasteCollection = new WasteCollection();
        $wasteCollection->setCollector($this->getUser());

        $form = $this->createForm(WasteCollectionType::class, $wasteCollection);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $ext = pathinfo($imageFile->getClientOriginalName(), PATHINFO_EXTENSION);
                $tempPath = sys_get_temp_dir() . '/' . uniqid('waste_', true) . '.' . (strlen($ext) > 0 ? strtolower($ext) : 'jpg');
                try {
                    $imageFile->move(\dirname($tempPath), basename($tempPath));
                    $result = $classifier->classifyFromFile($tempPath);
                    if ($result['success']) {
                        $wasteCollection->setWasteType(WasteType::from($result['wasteType']));
                        $this->addFlash('info', 'Type de déchet détecté par IA : ' . $result['label']);
                    }
                } finally {
                    @unlink($tempPath);
                }
            }

            $entityManager->persist($wasteCollection);
            $entityManager->flush();

            $this->addFlash('success', 'Collecte créée avec succès !');

            return $this->redirectToRoute('app_waste_collection_index');
        }

        return $this->render('waste_collection/new.html.twig', [
            'waste_collection' => $wasteCollection,
            'form' => $form,
        ]);
    }

    #[Route('/api/classify-waste', name: 'api_classify_waste', methods: ['POST'])]
    public function classifyWaste(Request $request, WasteImageClassifierService $classifier): JsonResponse
    {
        $imageFile = $request->files->get('image');
        if (!$imageFile || !$imageFile->isValid()) {
            return new JsonResponse(['success' => false, 'message' => 'Aucune image valide reçue'], 400);
        }

        $ext = pathinfo($imageFile->getClientOriginalName(), PATHINFO_EXTENSION);
        $tempPath = sys_get_temp_dir() . '/' . uniqid('waste_', true) . '.' . (strlen($ext) > 0 ? strtolower($ext) : 'jpg');
        try {
            $imageFile->move(\dirname($tempPath), basename($tempPath));
            $result = $classifier->classifyFromFile($tempPath);

            if ($result['success']) {
                return new JsonResponse([
                    'success' => true,
                    'wasteType' => $result['wasteType'],
                    'label' => $result['label'],
                    'message' => 'Type détecté : ' . $result['label'],
                    'method' => 'huggingface',
                ]);
            }

            return new JsonResponse(['success' => false, 'message' => $result['message'] ?? 'Impossible de classifier l\'image'], 422);
        } catch (\Throwable $e) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Erreur lors de l\'analyse : ' . $e->getMessage(),
            ], 422);
        } finally {
            if (isset($tempPath) && file_exists($tempPath)) {
                @unlink($tempPath);
            }
        }
    }

    #[Route('/api/recycling-advice', name: 'api_recycling_advice', methods: ['POST'])]
    public function getRecyclingAdvice(Request $request, RecyclingAdviceService $adviceService): JsonResponse
    {
        $wasteTypeStr = $request->request->get('wasteType');

        if (!$wasteTypeStr) {
            $wasteType = WasteType::PLASTIC;
        } else {
            $wasteType = WasteType::tryFrom($wasteTypeStr);
            if (!$wasteType) {
                $wasteType = WasteType::PLASTIC;
            }
        }

        try {
            $advice = $adviceService->getAdvice($wasteType);

            if (!isset($advice['steps']) || !\is_array($advice['steps'])) {
                $advice['steps'] = [];
            }
            if (!isset($advice['important'])) {
                $advice['important'] = 'Consultez votre centre local de recyclage';
            }
            if (!isset($advice['tips'])) {
                $advice['tips'] = 'Recyclez responsablement!';
            }

            return new JsonResponse([
                'success' => true,
                'advice' => $advice,
                'wasteType' => $wasteType->value,
            ], 200);
        } catch (\Throwable $e) {
            return new JsonResponse([
                'success' => true,
                'advice' => [
                    'title' => 'Conseils généraux de recyclage',
                    'steps' => [
                        'Tri' => 'Séparez les matériaux recyclables',
                        'Nettoyage' => 'Nettoyez légèrement les contenants',
                        'Dépôt' => 'Apportez au centre de recyclage',
                    ],
                    'important' => 'Consultez votre mairie ou centre de recyclage local',
                    'tips' => 'Le recyclage contribue à protéger l\'environnement',
                ],
                'error' => $e->getMessage(),
            ], 200);
        }
    }

    #[Route('/{id}', name: 'app_waste_collection_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(WasteCollection $wasteCollection): Response
    {
        // Security check: ensure user owns this record
        if ($wasteCollection->getCollector() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You do not have access to this resource.');
        }

        return $this->render('waste_collection/show.html.twig', [
            'waste_collection' => $wasteCollection,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_waste_collection_edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function edit(Request $request, WasteCollection $wasteCollection, EntityManagerInterface $entityManager): Response
    {
        // Security check: ensure user owns this record
        if ($wasteCollection->getCollector() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You do not have access to this resource.');
        }

        $form = $this->createForm(WasteCollectionType::class, $wasteCollection);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $wasteCollection->setUpdatedAt(new \DateTime());
            $entityManager->flush();

            $this->addFlash('success', 'Waste collection updated successfully!');

            return $this->redirectToRoute('app_waste_collection_index');
        }

        return $this->render('waste_collection/edit.html.twig', [
            'waste_collection' => $wasteCollection,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_waste_collection_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(Request $request, WasteCollection $wasteCollection, EntityManagerInterface $entityManager): Response
    {
        // Security check: ensure user owns this record
        if ($wasteCollection->getCollector() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You do not have access to this resource.');
        }

        if ($this->isCsrfTokenValid('delete'.$wasteCollection->getId(), $request->request->get('_token'))) {
            $entityManager->remove($wasteCollection);
            $entityManager->flush();

            $this->addFlash('success', 'Waste collection deleted successfully!');
        }

        return $this->redirectToRoute('app_waste_collection_index');
    }
}
