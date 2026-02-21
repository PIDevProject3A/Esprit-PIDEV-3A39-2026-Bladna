<?php

namespace App\Controller\Forum;

use App\Entity\ForumResponse;
use App\Entity\ForumTopic;
use App\Enum\ForumStatus;
use App\Form\Forum\ForumResponseType;
use App\Form\Forum\ForumTopicType;
use App\Repository\ForumCategoryRepository;
use App\Repository\ForumResponseRepository;
use App\Repository\ForumTopicRepository;
use App\Service\Forum\ForumAssistantService;
use App\Service\Forum\ForumSpamChecker;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/forum')]
class ForumController extends AbstractController
{
    #[Route('', name: 'app_forum_index', methods: ['GET'])]
    public function index(ForumTopicRepository $topicRepository): Response
    {
        $topics = $topicRepository->findApprovedTopics();

        return $this->render('forum/index.html.twig', [
            'topics' => $topics,
        ]);
    }

    #[Route('/assistant', name: 'app_forum_assistant', methods: ['GET', 'POST'])]
    public function assistant(Request $request, ForumAssistantService $assistant): Response
    {
        $question = '';
        $answer = null;
        $hasImage = false;

        if ($request->isMethod('POST') && $this->isCsrfTokenValid('forum_assistant', $request->request->get('_token'))) {
            $question = trim((string) $request->request->get('question', ''));
            $file = $request->files->get('image');

            if ($file !== null && $file->isValid()) {
                $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                $mime = $file->getMimeType();
                $size = $file->getSize();
                if (\in_array($mime, $allowed, true) && $size > 0 && $size <= 5 * 1024 * 1024) { // 5 MB
                    $content = file_get_contents($file->getPathname());
                    if ($content !== false) {
                        $answer = $assistant->answerWithImage($question, base64_encode($content), $mime);
                        $hasImage = true;
                        if ($question === '') {
                            $question = '[' . $file->getClientOriginalName() . ']';
                        }
                    }
                } else {
                    $answer = 'Please send a valid image (JPEG, PNG, GIF or WebP, max 5 MB).';
                    $hasImage = true;
                }
            }

            if ($answer === null && $question !== '') {
                $answer = $assistant->answer($question);
            }

            if ($answer === null && $question === '' && ($file === null || !$file->isValid())) {
                $answer = 'Type a question or send a photo of a place to ask (e.g. "Can I do an event here?", "How to clean this place?").';
            }
        }

        return $this->render('forum/assistant.html.twig', [
            'question' => $question,
            'answer' => $answer,
            'has_image' => $hasImage ?? false,
        ]);
    }

    #[Route('/my-topics', name: 'app_forum_my_topics', methods: ['GET'])]
    public function myTopics(
        Request $request,
        ForumTopicRepository $topicRepository,
        ForumCategoryRepository $categoryRepository
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $statusParam = $request->query->get('status'); // null, 'pending', 'approved', 'rejected'
        $categoryParam = $request->query->get('category'); // null ou id
        $orderParam = $request->query->get('order', 'desc'); // 'asc' ou 'desc'

        $status = null;
        if ($statusParam && in_array($statusParam, ['pending', 'approved', 'rejected'], true)) {
            $status = ForumStatus::from($statusParam);
        }

        $categoryId = $categoryParam !== null && $categoryParam !== '' ? (int) $categoryParam : null;

        $topics = $topicRepository->findByAuthorWithFilters(
            $this->getUser(),
            $status,
            $categoryId,
            $orderParam
        );

        // Statistiques pour l'utilisateur
        $allUserTopics = $topicRepository->findByAuthor($this->getUser());
        $stats = [
            'total' => count($allUserTopics),
            'pending' => count(array_filter($allUserTopics, fn($t) => $t->getStatus() === ForumStatus::PENDING)),
            'approved' => count(array_filter($allUserTopics, fn($t) => $t->getStatus() === ForumStatus::APPROVED)),
            'rejected' => count(array_filter($allUserTopics, fn($t) => $t->getStatus() === ForumStatus::REJECTED)),
        ];

        $categories = $categoryRepository->findAll();

        return $this->render('forum/my_topics.html.twig', [
            'topics' => $topics,
            'categories' => $categories,
            'stats' => $stats,
            'current_status' => $statusParam,
            'current_category' => $categoryId,
            'current_order' => $orderParam,
        ]);
    }

    #[Route('/topic/new', name: 'app_forum_topic_new', methods: ['GET', 'POST'])]
    public function newTopic(
        Request $request,
        EntityManagerInterface $em,
        ForumSpamChecker $spamChecker
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $topic = new ForumTopic();
        $topic->setAuthor($this->getUser());
        $topic->setStatus(ForumStatus::PENDING);

        $form = $this->createForm(ForumTopicType::class, $topic);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($form->has('website') && trim((string) $form->get('website')->getData()) !== '') {
                $this->addFlash('danger', 'Your submission was rejected by our security check.');
                return $this->render('forum/topic_form.html.twig', [
                    'form' => $form->createView(),
                    'is_edit' => false,
                ]);
            }
            $result = $spamChecker->checkTopic($topic->getTitle() ?? '', $topic->getContent() ?? '');
            if ($result->isSpam()) {
                foreach ($result->getReasons() as $reason) {
                    $this->addFlash('danger', $reason);
                }
                return $this->render('forum/topic_form.html.twig', [
                    'form' => $form->createView(),
                    'is_edit' => false,
                ]);
            }
            $em->persist($topic);
            $em->flush();

            $this->addFlash('success', 'Your topic has been created and will be visible after admin approval.');

            return $this->redirectToRoute('app_forum_index');
        }

        return $this->render('forum/topic_form.html.twig', [
            'form' => $form->createView(),
            'is_edit' => false,
        ]);
    }

    #[Route('/topic/{id}', name: 'app_forum_topic_show', methods: ['GET'])]
    public function showTopic(
        ForumTopic $topic,
        ForumResponseRepository $responseRepository
    ): Response {
        if ($topic->getStatus() !== ForumStatus::APPROVED) {
            throw $this->createNotFoundException();
        }

        $responses = $responseRepository->findApprovedByTopic($topic);

        return $this->render('forum/show.html.twig', [
            'topic' => $topic,
            'posts' => $responses,
        ]);
    }

    #[Route('/topic/{id}/reply', name: 'app_forum_topic_reply', methods: ['GET', 'POST'])]
    public function replyTopic(
        ForumTopic $topic,
        Request $request,
        ForumResponseRepository $responseRepository,
        EntityManagerInterface $em,
        ForumSpamChecker $spamChecker
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        if ($topic->getStatus() !== ForumStatus::APPROVED) {
            throw $this->createNotFoundException();
        }

        $responses = $responseRepository->findByTopic($topic);

        $response = new ForumResponse();
        $response->setTopic($topic);
        $response->setAuthor($this->getUser());
        $response->setStatus(ForumStatus::PENDING);

        $form = $this->createForm(ForumResponseType::class, $response);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($form->has('website') && trim((string) $form->get('website')->getData()) !== '') {
                $this->addFlash('danger', 'Your submission was rejected by our security check.');
                return $this->render('forum/reply.html.twig', [
                    'topic' => $topic,
                    'form' => $form->createView(),
                    'responses' => $responses,
                ]);
            }
            $result = $spamChecker->checkResponse($response->getContent() ?? '');
            if ($result->isSpam()) {
                foreach ($result->getReasons() as $reason) {
                    $this->addFlash('danger', $reason);
                }
                return $this->render('forum/reply.html.twig', [
                    'topic' => $topic,
                    'form' => $form->createView(),
                    'responses' => $responses,
                ]);
            }
            $em->persist($response);
            $em->flush();

            $this->addFlash('success', 'Your reply has been submitted and will be visible after approval.');

            return $this->redirectToRoute('app_forum_topic_reply', ['id' => $topic->getId()]);
        }

        return $this->render('forum/reply.html.twig', [
            'topic' => $topic,
            'form' => $form->createView(),
            'responses' => $responses,
        ]);
    }

    #[Route('/topic/{id}/edit', name: 'app_forum_topic_edit', methods: ['GET', 'POST'])]
    public function editTopic(
        ForumTopic $topic,
        Request $request,
        EntityManagerInterface $em,
        ForumSpamChecker $spamChecker
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        if ($topic->getAuthor() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(ForumTopicType::class, $topic);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($form->has('website') && trim((string) $form->get('website')->getData()) !== '') {
                $this->addFlash('danger', 'Your submission was rejected by our security check.');
                return $this->render('forum/topic_form.html.twig', ['form' => $form->createView(), 'is_edit' => true]);
            }
            $result = $spamChecker->checkTopic($topic->getTitle() ?? '', $topic->getContent() ?? '');
            if ($result->isSpam()) {
                foreach ($result->getReasons() as $reason) {
                    $this->addFlash('danger', $reason);
                }
                return $this->render('forum/topic_form.html.twig', ['form' => $form->createView(), 'is_edit' => true]);
            }
            $topic->setStatus(ForumStatus::PENDING);
            $em->flush();

            $this->addFlash('success', 'Your topic has been updated and will be reviewed by an administrator.');

            return $this->redirectToRoute('app_forum_index');
        }

        return $this->render('forum/topic_form.html.twig', [
            'form' => $form->createView(),
            'is_edit' => true,
        ]);
    }

    #[Route('/topic/{id}/delete', name: 'app_forum_topic_delete', methods: ['POST'])]
    public function deleteTopic(
        ForumTopic $topic,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        if ($topic->getAuthor() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('delete_topic_'.$topic->getId(), $request->request->get('_token'))) {
            $em->remove($topic);
            $em->flush();
            $this->addFlash('success', 'Topic deleted.');
        }

        return $this->redirectToRoute('app_forum_index');
    }

    #[Route('/response/{id}/edit', name: 'app_forum_response_edit', methods: ['GET', 'POST'])]
    public function editResponse(
        ForumResponse $response,
        Request $request,
        EntityManagerInterface $em,
        ForumSpamChecker $spamChecker
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        if ($response->getAuthor() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }
        if ($response->getStatus() !== ForumStatus::PENDING) {
            $this->addFlash('danger', 'Only pending replies can be edited. Approved or rejected replies can only be viewed.');
            return $this->redirectToRoute('app_forum_topic_reply', ['id' => $response->getTopic()->getId()]);
        }

        $form = $this->createForm(ForumResponseType::class, $response);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($form->has('website') && trim((string) $form->get('website')->getData()) !== '') {
                $this->addFlash('danger', 'Your submission was rejected by our security check.');
                return $this->render('forum/response_form.html.twig', [
                    'form' => $form->createView(),
                    'response' => $response,
                    'topic' => $response->getTopic(),
                    'is_edit' => true,
                ]);
            }
            $result = $spamChecker->checkResponse($response->getContent() ?? '');
            if ($result->isSpam()) {
                foreach ($result->getReasons() as $reason) {
                    $this->addFlash('danger', $reason);
                }
                return $this->render('forum/response_form.html.twig', [
                    'form' => $form->createView(),
                    'response' => $response,
                    'topic' => $response->getTopic(),
                    'is_edit' => true,
                ]);
            }
            $response->setStatus(ForumStatus::PENDING);
            $response->setUpdatedAt(new \DateTime());
            $em->flush();

            $this->addFlash('success', 'Your reply has been updated and will be reviewed by an administrator.');

            return $this->redirectToRoute('app_forum_topic_reply', ['id' => $response->getTopic()->getId()]);
        }

        return $this->render('forum/response_form.html.twig', [
            'form' => $form->createView(),
            'response' => $response,
            'topic' => $response->getTopic(),
            'is_edit' => true,
        ]);
    }

    #[Route('/response/{id}/delete', name: 'app_forum_response_delete', methods: ['POST'])]
    public function deleteResponse(
        ForumResponse $response,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        if ($response->getAuthor() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }
        if ($response->getStatus() !== ForumStatus::PENDING) {
            $this->addFlash('danger', 'Only pending replies can be deleted. Approved or rejected replies can only be viewed.');
            return $this->redirectToRoute('app_forum_topic_reply', ['id' => $response->getTopic()->getId()]);
        }

        $topicId = $response->getTopic()->getId();

        if ($this->isCsrfTokenValid('delete_response_'.$response->getId(), $request->request->get('_token'))) {
            $em->remove($response);
            $em->flush();
            $this->addFlash('success', 'Reply deleted.');
        }

        return $this->redirectToRoute('app_forum_topic_reply', ['id' => $topicId]);
    }

    #[Route('/my-responses', name: 'app_forum_my_responses', methods: ['GET'])]
    public function myResponses(
        Request $request,
        ForumResponseRepository $responseRepository,
        ForumTopicRepository $topicRepository
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $statusParam = $request->query->get('status');
        $topicParam = $request->query->get('topic');
        $orderParam = $request->query->get('order', 'desc');

        $status = null;
        if ($statusParam && in_array($statusParam, ['pending', 'approved', 'rejected'], true)) {
            $status = ForumStatus::from($statusParam);
        }

        $topicId = $topicParam !== null && $topicParam !== '' ? (int) $topicParam : null;

        $responses = $responseRepository->findByAuthorWithFilters(
            $this->getUser(),
            $status,
            $topicId,
            $orderParam
        );

        // Statistiques
        $allUserResponses = $responseRepository->findByAuthor($this->getUser());
        $stats = [
            'total' => count($allUserResponses),
            'pending' => count(array_filter($allUserResponses, fn($r) => $r->getStatus() === ForumStatus::PENDING)),
            'approved' => count(array_filter($allUserResponses, fn($r) => $r->getStatus() === ForumStatus::APPROVED)),
            'rejected' => count(array_filter($allUserResponses, fn($r) => $r->getStatus() === ForumStatus::REJECTED)),
        ];

        // Liste des topics pour le filtre
        $userTopics = $topicRepository->findByAuthor($this->getUser());

        return $this->render('forum/my_responses.html.twig', [
            'responses' => $responses,
            'topics' => $userTopics,
            'stats' => $stats,
            'current_status' => $statusParam,
            'current_topic' => $topicId,
            'current_order' => $orderParam,
        ]);
    }
}


