<?php

namespace App\Controller\Authentification;

use App\Entity\User;
use App\Entity\WasteCollection;
use App\Enum\UserType;
use App\Form\WasteCollectionType;
use App\Repository\WasteCollectionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/waste-collection')]
class WasteCollectionController extends AbstractController
{
    #[Route('', name: 'app_waste_collection_index', methods: ['GET'])]
    public function index(WasteCollectionRepository $wasteCollectionRepository): Response
    {
        $wasteCollections = $wasteCollectionRepository->findBy(
            ['collector' => $this->getUser()],
            ['collectionDate' => 'DESC']
        );

        return $this->render('waste_collection/index.html.twig', [
            'waste_collections' => $wasteCollections,
        ]);
    }

    #[Route('/new', name: 'app_waste_collection_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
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
            $entityManager->persist($wasteCollection);
            $entityManager->flush();

            $this->addFlash('success', 'Waste collection created successfully!');

            return $this->redirectToRoute('app_waste_collection_index');
        }

        return $this->render('waste_collection/new.html.twig', [
            'waste_collection' => $wasteCollection,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_waste_collection_show', methods: ['GET'])]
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

    #[Route('/{id}/edit', name: 'app_waste_collection_edit', methods: ['GET', 'POST'])]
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

    #[Route('/{id}/delete', name: 'app_waste_collection_delete', methods: ['POST'])]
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
