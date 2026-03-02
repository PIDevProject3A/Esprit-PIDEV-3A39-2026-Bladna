<?php

namespace App\Controller\Authentification;

use App\Entity\Donation;
use App\Form\Authentification\DonationType;
use App\Repository\DonationRepository;
use App\Service\DonationPdfService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/donation')]
class DonationController extends AbstractController
{
    #[Route('', name: 'app_donation_index', methods: ['GET'])]
    public function index(DonationRepository $donationRepository): Response
    {
        $donations = $donationRepository->findBy(
            ['user' => $this->getUser()],
            ['donationDate' => 'DESC']
        );

        return $this->render('Authentification/donation/index.html.twig', [
            'donations' => $donations,
        ]);
    }

    #[Route('/new', name: 'app_donation_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $donation = new Donation();
        $donation->setUser($this->getUser());
        $donation->setTransactionStatus(\App\Enum\TransactionStatus::PENDING);

        $form = $this->createForm(DonationType::class, $donation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($donation);
            $entityManager->flush();

            $this->addFlash('success', 'Donation created successfully!');

            return $this->redirectToRoute('app_donation_index');
        }

        return $this->render('Authentification/donation/new.html.twig', [
            'donation' => $donation,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_donation_show', methods: ['GET'])]
    public function show(Donation $donation): Response
    {
        // Security check: ensure user owns this record
        if ($donation->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You do not have access to this resource.');
        }

        return $this->render('Authentification/donation/show.html.twig', [
            'donation' => $donation,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_donation_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Donation $donation, EntityManagerInterface $entityManager): Response
    {
        // Security check: ensure user owns this record
        if ($donation->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You do not have access to this resource.');
        }

        $form = $this->createForm(DonationType::class, $donation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Donation updated successfully!');

            return $this->redirectToRoute('app_donation_index');
        }

        return $this->render('Authentification/donation/edit.html.twig', [
            'donation' => $donation,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/pdf', name: 'app_donation_pdf', methods: ['GET'])]
    public function downloadPdf(Donation $donation, DonationPdfService $pdfService): Response
    {
        // Security check: ensure user owns this record
        if ($donation->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You do not have access to this resource.');
        }

        $pdfContent = $pdfService->generatePdf($donation);
        $filename = $pdfService->getFilename($donation);

        return new Response($pdfContent, Response::HTTP_OK, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => sprintf('attachment; filename="%s"', $filename),
        ]);
    }

    #[Route('/{id}', name: 'app_donation_delete', methods: ['POST'])]
    public function delete(Request $request, Donation $donation, EntityManagerInterface $entityManager): Response
    {
        // Security check: ensure user owns this record
        if ($donation->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You do not have access to this resource.');
        }

        if ($this->isCsrfTokenValid('delete'.$donation->getId(), $request->request->get('_token'))) {
            $entityManager->remove($donation);
            $entityManager->flush();

            $this->addFlash('success', 'Donation deleted successfully!');
        }

        return $this->redirectToRoute('app_donation_index');
    }
}
