<?php

namespace App\Controller\Admin;

use App\Entity\FraudAlert;
use App\Repository\FraudAlertRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/blocked-registrations')]
class BlockedRegistrationsController extends AbstractController
{
    #[Route('', name: 'app_admin_blocked_registrations', methods: ['GET'])]
    public function index(FraudAlertRepository $fraudAlertRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN_EVENT_MANAGER');

        $alerts = $fraudAlertRepository->findUnresolved();

        return $this->render('admin/blocked_registrations/index.html.twig', [
            'alerts' => $alerts,
        ]);
    }

    #[Route('/{id}/unblock', name: 'app_admin_blocked_registration_unblock', methods: ['POST'])]
    public function unblock(Request $request, FraudAlert $alert, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN_EVENT_MANAGER');

        if ($this->isCsrfTokenValid('unblock_' . $alert->getId(), $request->request->get('_token'))) {
            $user = $alert->getUser();
            if ($user !== null) {
                $user->setRegistrationBlocked(false);
            }
            $alert->setResolvedAt(new \DateTime());
            $entityManager->flush();
            $this->addFlash('success', 'User has been unblocked and can register again.');
        }

        return $this->redirectToRoute('app_admin_blocked_registrations');
    }
}
