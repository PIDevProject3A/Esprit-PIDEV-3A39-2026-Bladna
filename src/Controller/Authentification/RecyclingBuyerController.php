<?php

namespace App\Controller\Authentification;

use App\Entity\RecyclingBuyer;
use App\Entity\User;
use App\Enum\UserType;
use App\Form\Authentification\RecyclingBuyerType;
use App\Repository\RecyclingBuyerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/recycling-buyer')]
class RecyclingBuyerController extends AbstractController
{
    #[Route('', name: 'app_recycling_buyer_index', methods: ['GET'])]
    public function index(RecyclingBuyerRepository $recyclingBuyerRepository): Response
    {
        $recyclingBuyers = $recyclingBuyerRepository->findBy(['user' => $this->getUser()]);

        return $this->render('Authentification/recycling_buyer/index.html.twig', [
            'recycling_buyers' => $recyclingBuyers,
        ]);
    }

    #[Route('/new', name: 'app_recycling_buyer_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Only Buyers can register as recycling buyers
        $user = $this->getUser();
        if ($user instanceof User && $user->getUserType() !== UserType::BUYER) {
            $this->addFlash('error', 'Only buyers can register as recycling buyers.');
            return $this->redirectToRoute('app_dashboard');
        }

        $recyclingBuyer = new RecyclingBuyer();
        $recyclingBuyer->setUser($this->getUser());

        $form = $this->createForm(RecyclingBuyerType::class, $recyclingBuyer);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($recyclingBuyer);
            $entityManager->flush();

            $this->addFlash('success', 'Recycling buyer created successfully!');

            return $this->redirectToRoute('app_recycling_buyer_index');
        }

        return $this->render('Authentification/recycling_buyer/new.html.twig', [
            'recycling_buyer' => $recyclingBuyer,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_recycling_buyer_show', methods: ['GET'])]
    public function show(RecyclingBuyer $recyclingBuyer): Response
    {
        // Security check: ensure user owns this record
        if ($recyclingBuyer->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You do not have access to this resource.');
        }

        return $this->render('Authentification/recycling_buyer/show.html.twig', [
            'recycling_buyer' => $recyclingBuyer,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_recycling_buyer_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, RecyclingBuyer $recyclingBuyer, EntityManagerInterface $entityManager): Response
    {
        // Security check: ensure user owns this record
        if ($recyclingBuyer->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You do not have access to this resource.');
        }

        $form = $this->createForm(RecyclingBuyerType::class, $recyclingBuyer);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Recycling buyer updated successfully!');

            return $this->redirectToRoute('app_recycling_buyer_index');
        }

        return $this->render('Authentification/recycling_buyer/edit.html.twig', [
            'recycling_buyer' => $recyclingBuyer,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_recycling_buyer_delete', methods: ['POST'])]
    public function delete(Request $request, RecyclingBuyer $recyclingBuyer, EntityManagerInterface $entityManager): Response
    {
        // Security check: ensure user owns this record
        if ($recyclingBuyer->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You do not have access to this resource.');
        }

        if ($this->isCsrfTokenValid('delete'.$recyclingBuyer->getId(), $request->request->get('_token'))) {
            $entityManager->remove($recyclingBuyer);
            $entityManager->flush();

            $this->addFlash('success', 'Recycling buyer deleted successfully!');
        }

        return $this->redirectToRoute('app_recycling_buyer_index');
    }
}
