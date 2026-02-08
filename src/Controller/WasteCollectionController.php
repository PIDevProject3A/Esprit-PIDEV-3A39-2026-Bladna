<?php

namespace App\Controller;

use App\Entity\WasteCollection;
use App\Form\WasteCollectionType;
use App\Repository\WasteCollectionRepository;
use App\Service\WasteCollectionSessionAdapter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/waste-collection')]
class WasteCollectionController extends AbstractController
{
    private const ENABLE_DATABASE_PERSIST = true;

    #[Route('/', name: 'app_waste_collection_index', methods: ['GET'])]
    public function index(WasteCollectionRepository $wasteCollectionRepository, Request $request): Response
    {
        $wasteCollections = [];
        $fromSession = false;
        
        try {
            $wasteCollections = $wasteCollectionRepository->findBy([], ['createdAt' => 'DESC']);
        } catch (\Throwable $e) {
            $session = $request->getSession();
            $sessionData = $session->get('waste_collections', []);
            $wasteCollections = array_map(function($data) {
                return WasteCollectionSessionAdapter::fromArray($data);
            }, $sessionData);
            $fromSession = true;
            if (empty($wasteCollections)) {
                $this->addFlash('info', 'Base de données non disponible. Les données sont stockées temporairement en session.');
            }
        }

        return $this->render('waste_collection/index.html.twig', [
            'waste_collections' => $wasteCollections,
            'from_session' => $fromSession,
        ]);
    }

    #[Route('/new', name: 'app_waste_collection_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $wasteCollection = new WasteCollection();

        $form = $this->createForm(WasteCollectionType::class, $wasteCollection);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $saved = false;
            
            if (self::ENABLE_DATABASE_PERSIST) {
                try {
                    $entityManager->persist($wasteCollection);
                    $entityManager->flush();
                    $this->addFlash('success', 'Collecte enregistrée avec succès !');
                    $saved = true;
                } catch (\Throwable $e) {
                    $this->addFlash('error', 'Erreur lors de l\'enregistrement en base de données. Vérifiez que SQLite est activé dans PHP.');
                    $session = $request->getSession();
                    $collections = $session->get('waste_collections', []);
                    $collectionData = [
                        'id' => count($collections) + 1,
                        'location' => $wasteCollection->getLocation(),
                        'wasteType' => $wasteCollection->getWasteType()?->value,
                        'quantity' => $wasteCollection->getQuantity(),
                        'unit' => $wasteCollection->getUnit(),
                        'collectionDate' => $wasteCollection->getCollectionDate()?->format('Y-m-d H:i:s'),
                        'gpsLocation' => $wasteCollection->getGpsLocation(),
                        'status' => $wasteCollection->getStatus()?->value,
                        'description' => $wasteCollection->getDescription(),
                        'createdAt' => $wasteCollection->getCreatedAt()?->format('Y-m-d H:i:s'),
                    ];
                    $collections[] = $collectionData;
                    $session->set('waste_collections', $collections);
                    $this->addFlash('info', 'Collecte sauvegardée temporairement en session.');
                    $saved = true;
                }
            } else {
                $this->addFlash('success', 'Collecte validée avec succès (première validation, non enregistrée en base).');
            }

            if ($saved) {
                return $this->redirectToRoute('app_waste_collection_index');
            }
        }

        return $this->render('waste_collection/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_waste_collection_show', methods: ['GET'])]
    public function show(int $id, Request $request, WasteCollectionRepository $wasteCollectionRepository): Response
    {
        $wasteCollection = null;
        
        try {
            $wasteCollection = $wasteCollectionRepository->find($id);
        } catch (\Throwable $e) {
            $session = $request->getSession();
            $sessionData = $session->get('waste_collections', []);
            foreach ($sessionData as $data) {
                if (($data['id'] ?? 0) == $id) {
                    $wasteCollection = WasteCollectionSessionAdapter::fromArray($data);
                    break;
                }
            }
        }
        
        if (!$wasteCollection) {
            throw $this->createNotFoundException('Collecte non trouvée.');
        }
        
        return $this->render('waste_collection/show.html.twig', [
            'waste_collection' => $wasteCollection,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_waste_collection_edit', methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request, WasteCollectionRepository $wasteCollectionRepository, EntityManagerInterface $entityManager): Response
    {
        $wasteCollection = null;
        $fromSession = false;
        $sessionIndex = null;
        
        try {
            $wasteCollection = $wasteCollectionRepository->find($id);
        } catch (\Throwable $e) {
            $session = $request->getSession();
            $sessionData = $session->get('waste_collections', []);
            foreach ($sessionData as $index => $data) {
                if (($data['id'] ?? 0) == $id) {
                    $adapter = WasteCollectionSessionAdapter::fromArray($data);
                    $wasteCollection = new WasteCollection();
                    $wasteCollection->setLocation($adapter->location);
                    $wasteCollection->setWasteType($adapter->wasteType);
                    $wasteCollection->setQuantity($adapter->quantity);
                    $wasteCollection->setUnit($adapter->unit);
                    $wasteCollection->setCollectionDate($adapter->collectionDate);
                    $wasteCollection->setGpsLocation($adapter->gpsLocation);
                    $wasteCollection->setStatus($adapter->status);
                    $wasteCollection->setDescription($adapter->description);
                    $fromSession = true;
                    $sessionIndex = $index;
                    break;
                }
            }
        }
        
        if (!$wasteCollection) {
            throw $this->createNotFoundException('Collecte non trouvée.');
        }

        $form = $this->createForm(WasteCollectionType::class, $wasteCollection);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($fromSession) {
                $session = $request->getSession();
                $sessionData = $session->get('waste_collections', []);
                if ($sessionIndex !== null && isset($sessionData[$sessionIndex])) {
                    $sessionData[$sessionIndex] = [
                        'id' => $id,
                        'location' => $wasteCollection->getLocation(),
                        'wasteType' => $wasteCollection->getWasteType()?->value,
                        'quantity' => $wasteCollection->getQuantity(),
                        'unit' => $wasteCollection->getUnit(),
                        'collectionDate' => $wasteCollection->getCollectionDate()?->format('Y-m-d H:i:s'),
                        'gpsLocation' => $wasteCollection->getGpsLocation(),
                        'status' => $wasteCollection->getStatus()?->value,
                        'description' => $wasteCollection->getDescription(),
                        'createdAt' => $sessionData[$sessionIndex]['createdAt'] ?? date('Y-m-d H:i:s'),
                        'updatedAt' => date('Y-m-d H:i:s'),
                    ];
                    $session->set('waste_collections', $sessionData);
                    $this->addFlash('success', 'Collecte modifiée avec succès !');
                }
            } else {
                try {
                    $wasteCollection->setUpdatedAt(new \DateTime());
                    $entityManager->flush();
                    $this->addFlash('success', 'Collecte modifiée avec succès !');
                } catch (\Throwable $e) {
                    $this->addFlash('error', 'Erreur lors de la modification en base de données.');
                }
            }

            return $this->redirectToRoute('app_waste_collection_index');
        }

        return $this->render('waste_collection/edit.html.twig', [
            'waste_collection' => $wasteCollection,
            'collection_id' => $id,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/delete', name: 'app_waste_collection_delete', methods: ['POST'])]
    public function delete(int $id, Request $request, WasteCollectionRepository $wasteCollectionRepository, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('delete'.$id, $request->request->get('_token'))) {
            $this->addFlash('error', 'Token CSRF invalide.');
            return $this->redirectToRoute('app_waste_collection_index');
        }
        
        $deleted = false;
        
        try {
            $wasteCollection = $wasteCollectionRepository->find($id);
            if ($wasteCollection) {
                $entityManager->remove($wasteCollection);
                $entityManager->flush();
                $deleted = true;
            }
        } catch (\Throwable $e) {
            $session = $request->getSession();
            $sessionData = $session->get('waste_collections', []);
            $sessionData = array_filter($sessionData, function($data) use ($id) {
                return ($data['id'] ?? 0) != $id;
            });
            $session->set('waste_collections', array_values($sessionData));
            $deleted = true;
        }
        
        if ($deleted) {
            $this->addFlash('success', 'Collecte supprimée avec succès !');
        } else {
            $this->addFlash('error', 'Collecte non trouvée.');
        }

        return $this->redirectToRoute('app_waste_collection_index');
    }
}