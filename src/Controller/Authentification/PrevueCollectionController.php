<?php

namespace App\Controller\Authentification;

use App\Entity\PrevueCollection;
use App\Entity\User;
use App\Enum\UserType;
use App\Form\PrevueCollectionType;
use App\Repository\PrevueCollectionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/prevue-collection')]
class PrevueCollectionController extends AbstractController
{
    #[Route('', name: 'app_prevue_collection_index', methods: ['GET'])]
    public function index(PrevueCollectionRepository $prevueCollectionRepository): Response
    {
        $user = $this->getUser();
        $prevueCollections = $prevueCollectionRepository->findBy(['collector' => $user]);

        return $this->render('prevue_collection/index.html.twig', [
            'prevue_collections' => $prevueCollections,
        ]);
    }

    #[Route('/new', name: 'app_prevue_collection_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if ($user instanceof User && $user->getUserType() !== UserType::COLLECTOR) {
            $this->addFlash('error', 'Only collectors can manage preview collections.');
            return $this->redirectToRoute('app_dashboard');
        }

        $prevueCollection = new PrevueCollection();
        $prevueCollection->setCollector($user);

        $form = $this->createForm(PrevueCollectionType::class, $prevueCollection);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($prevueCollection);
            $entityManager->flush();

            $this->addFlash('success', 'Prévision de collecte créée avec succès !');

            return $this->redirectToRoute('app_prevue_collection_index');
        }

        return $this->render('prevue_collection/new.html.twig', [
            'prevue_collection' => $prevueCollection,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_prevue_collection_show', methods: ['GET'])]
    public function show(PrevueCollection $prevueCollection): Response
    {
        if ($prevueCollection->getCollector() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Access denied.');
        }

        return $this->render('prevue_collection/show.html.twig', [
            'prevue_collection' => $prevueCollection,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_prevue_collection_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, PrevueCollection $prevueCollection, EntityManagerInterface $entityManager): Response
    {
        if ($prevueCollection->getCollector() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Access denied.');
        }

        $form = $this->createForm(PrevueCollectionType::class, $prevueCollection);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Prévision de collecte mise à jour !');

            return $this->redirectToRoute('app_prevue_collection_index');
        }

        return $this->render('prevue_collection/edit.html.twig', [
            'prevue_collection' => $prevueCollection,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_prevue_collection_delete', methods: ['POST'])]
    public function delete(Request $request, PrevueCollection $prevueCollection, EntityManagerInterface $entityManager): Response
    {
        if ($prevueCollection->getCollector() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Access denied.');
        }

        if ($this->isCsrfTokenValid('delete'.$prevueCollection->getId(), $request->request->get('_token'))) {
            $entityManager->remove($prevueCollection);
            $entityManager->flush();

            $this->addFlash('success', 'Prévision de collecte supprimée !');
        }

        return $this->redirectToRoute('app_prevue_collection_index');
    }
}
