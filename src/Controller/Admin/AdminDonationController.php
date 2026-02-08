<?php

namespace App\Controller\Admin;

use App\Entity\Donation;
use App\Enum\TransactionStatus;
use App\Repository\DonationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/donations')]
class AdminDonationController extends AbstractController
{
    #[Route('', name: 'app_admin_donations', methods: ['GET'])]
    public function index(DonationRepository $donationRepository, Request $request): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $statusFilter = $request->query->get('status');
        $typeFilter = $request->query->get('type');

        $qb = $donationRepository->createQueryBuilder('d')
            ->orderBy('d.donationDate', 'DESC');

        if ($statusFilter) {
            $status = TransactionStatus::from($statusFilter);
            $qb->andWhere('d.transactionStatus = :status')
               ->setParameter('status', $status);
        }

        if ($typeFilter) {
            $qb->andWhere('d.donationType = :type')
               ->setParameter('type', $typeFilter);
        }

        $donations = $qb->getQuery()->getResult();

        // Stats
        $pendingDonations = $donationRepository->findByTransactionStatus('Pending');
        $completedDonations = $donationRepository->findByTransactionStatus('Completed');
        $totalAmount = $donationRepository->getTotalDonationAmount();

        return $this->render('admin/donations/index.html.twig', [
            'donations' => $donations,
            'pending_count' => count($pendingDonations),
            'completed_count' => count($completedDonations),
            'total_amount' => $totalAmount,
            'current_status' => $statusFilter,
            'current_type' => $typeFilter,
        ]);
    }

    #[Route('/{id}/accept', name: 'app_admin_donation_accept', methods: ['POST'])]
    public function accept(
        Donation $donation,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if ($this->isCsrfTokenValid('accept_donation_'.$donation->getId(), $request->request->get('_token'))) {
            $donation->setTransactionStatus(TransactionStatus::COMPLETED);
            $em->flush();

            $this->addFlash('success', 'Donation accepted successfully.');
        }

        return $this->redirectToRoute('app_admin_donations');
    }

    #[Route('/{id}/reject', name: 'app_admin_donation_reject', methods: ['POST'])]
    public function reject(
        Donation $donation,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if ($this->isCsrfTokenValid('reject_donation_'.$donation->getId(), $request->request->get('_token'))) {
            $em->remove($donation);
            $em->flush();

            $this->addFlash('success', 'Donation rejected and removed.');
        }

        return $this->redirectToRoute('app_admin_donations');
    }

    #[Route('/{id}', name: 'app_admin_donation_show', methods: ['GET'])]
    public function show(Donation $donation): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        return $this->render('admin/donations/show.html.twig', [
            'donation' => $donation,
        ]);
    }
}
