<?php

namespace App\Controller\Admin;

use App\Entity\ForumResponse;
use App\Entity\ForumTopic;
use App\Enum\ForumStatus;
use App\Repository\ForumResponseRepository;
use App\Repository\ForumTopicRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/forum')]
class AdminForumController extends AbstractController
{
    #[Route('/topics', name: 'app_admin_forum_topics', methods: ['GET'])]
    public function topics(ForumTopicRepository $topicRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $pendingTopics = $topicRepository->findPendingTopics();
        $allTopics = $topicRepository->findAllForAdmin();

        return $this->render('admin/forum/topics.html.twig', [
            'pending_topics' => $pendingTopics,
            'all_topics' => $allTopics,
        ]);
    }

    #[Route('/topic/{id}/approve', name: 'app_admin_forum_topic_approve', methods: ['POST'])]
    public function approveTopic(
        ForumTopic $topic,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if ($this->isCsrfTokenValid('approve_topic_'.$topic->getId(), $request->request->get('_token'))) {
            $topic->setStatus(ForumStatus::APPROVED);
            $em->flush();

            $this->addFlash('success', 'Topic approved successfully.');
        }

        return $this->redirectToRoute('app_admin_forum_topics');
    }

    #[Route('/topic/{id}/reject', name: 'app_admin_forum_topic_reject', methods: ['POST'])]
    public function rejectTopic(
        ForumTopic $topic,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if ($this->isCsrfTokenValid('reject_topic_'.$topic->getId(), $request->request->get('_token'))) {
            $topic->setStatus(ForumStatus::REJECTED);
            $em->flush();

            $this->addFlash('success', 'Topic rejected.');
        }

        return $this->redirectToRoute('app_admin_forum_topics');
    }

    #[Route('/responses', name: 'app_admin_forum_responses', methods: ['GET'])]
    public function responses(
        ForumResponseRepository $responseRepository,
        Request $request
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $statusFilter = $request->query->get('status');
        $pendingResponses = $responseRepository->findPendingResponses();
        $allResponses = $responseRepository->findAllForAdmin();

        // Filtrer toutes les réponses par statut si demandé
        $filteredResponses = $allResponses;
        if ($statusFilter) {
            $status = \App\Enum\ForumStatus::from($statusFilter);
            $filteredResponses = array_filter($allResponses, fn($r) => $r->getStatus() === $status);
        }

        return $this->render('admin/forum/responses.html.twig', [
            'pending_responses' => $pendingResponses,
            'all_responses' => $allResponses,
            'filtered_responses' => $filteredResponses,
            'current_status' => $statusFilter,
        ]);
    }

    #[Route('/response/{id}/approve', name: 'app_admin_forum_response_approve', methods: ['POST'])]
    public function approveResponse(
        ForumResponse $response,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if ($this->isCsrfTokenValid('approve_response_'.$response->getId(), $request->request->get('_token'))) {
            $response->setStatus(ForumStatus::APPROVED);
            $em->flush();

            $this->addFlash('success', 'Reply approved successfully.');
        }

        return $this->redirectToRoute('app_admin_forum_responses');
    }

    #[Route('/response/{id}/reject', name: 'app_admin_forum_response_reject', methods: ['POST'])]
    public function rejectResponse(
        ForumResponse $response,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if ($this->isCsrfTokenValid('reject_response_'.$response->getId(), $request->request->get('_token'))) {
            $response->setStatus(ForumStatus::REJECTED);
            $em->flush();

            $this->addFlash('success', 'Reply rejected.');
        }

        return $this->redirectToRoute('app_admin_forum_responses');
    }

    #[Route('/response/{id}/delete', name: 'app_admin_forum_response_delete', methods: ['POST'])]
    public function deleteResponse(
        ForumResponse $response,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if ($this->isCsrfTokenValid('delete_response_admin_'.$response->getId(), $request->request->get('_token'))) {
            $em->remove($response);
            $em->flush();

            $this->addFlash('success', 'Reply deleted successfully.');
        }

        return $this->redirectToRoute('app_admin_forum_responses');
    }
}

