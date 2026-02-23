<?php

namespace App\Controller\Authentification;

use App\Entity\User;
use App\Repository\UserRepository;
use App\Service\FaceRecognitionManager;
use Doctrine\ORM\EntityManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class FaceAuthController extends AbstractController
{
    public function __construct(
        private FaceRecognitionManager $faceRecognition,
        private EntityManagerInterface $entityManager,
        private LoggerInterface $logger,
        private JWTTokenManagerInterface $jwtManager,
    ) {
    }

    #[Route('/face/enroll', name: 'app_face_enroll', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function enrollPage(): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->render('Authentification/security/face_enroll.html.twig', [
            'hasExistingFace' => $user->getAzureFacePersonId() !== null,
            'provider' => $this->faceRecognition->getProvider(),
        ]);
    }

    #[Route('/face/enroll', name: 'app_face_enroll_submit', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function enroll(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();

        $data = json_decode($request->getContent(), true);
        if (!$data || empty($data['image'])) {
            return $this->json(['success' => false, 'message' => 'No image provided.'], 400);
        }

        // Validate and decode base64 image
        $imageData = $data['image'];
        if (str_contains($imageData, ',')) {
            $imageData = explode(',', $imageData, 2)[1];
        }
        $imageBinary = base64_decode($imageData, true);
        if ($imageBinary === false) {
            return $this->json(['success' => false, 'message' => 'Invalid image data.'], 400);
        }

        try {
            $personId = $this->faceRecognition->enrollFace(
                $user->getAzureFacePersonId(),
                $user->getFirstName() . ' ' . $user->getLastName(),
                $user->getId(),
                $imageBinary
            );

            $user->setAzureFacePersonId($personId);
            $this->entityManager->flush();

            return $this->json([
                'success' => true,
                'message' => 'Face registered successfully! You can now use facial login.',
            ]);
        } catch (\Exception $e) {
            $this->logger->error('Face enrollment failed: ' . $e->getMessage());

            $userMessage = $e->getMessage();
            if (str_contains($userMessage, 'UnsupportedFeature') || str_contains($userMessage, 'facerecognition')) {
                $userMessage = 'Azure Face Recognition access not yet approved. Apply at https://aka.ms/facerecognition';
            }

            return $this->json([
                'success' => false,
                'message' => $userMessage,
            ], 500);
        }
    }

    #[Route('/face/login', name: 'app_face_login', methods: ['POST'])]
    public function faceLogin(Request $request, UserRepository $userRepository): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        if (!$data || empty($data['image'])) {
            return $this->json(['success' => false, 'message' => 'No image provided.'], 400);
        }

        // Validate and decode base64 image
        $imageData = $data['image'];
        if (str_contains($imageData, ',')) {
            $imageData = explode(',', $imageData, 2)[1];
        }
        $imageBinary = base64_decode($imageData, true);
        if ($imageBinary === false) {
            return $this->json(['success' => false, 'message' => 'Invalid image data.'], 400);
        }

        try {
            $match = $this->faceRecognition->recognizeFace($imageBinary);

            if (!$match) {
                return $this->json(['success' => false, 'message' => 'Face not recognized. Please use email/password login or register your face first.'], 401);
            }

            $personId = $match['personId'];
            $confidence = $match['confidence'];
            $threshold = $this->faceRecognition->getConfidenceThreshold();

            if ($confidence < $threshold) {
                return $this->json(['success' => false, 'message' => 'Face recognition confidence too low. Please try again.'], 401);
            }

            // Find user by personId
            $user = $userRepository->findOneBy(['azureFacePersonId' => $personId]);
            if (!$user) {
                return $this->json(['success' => false, 'message' => 'No account linked to this face.'], 401);
            }

            // Login the user via JWT cookie
            $token = $this->jwtManager->create($user);

            $response = new JsonResponse([
                'success' => true,
                'message' => 'Welcome back, ' . $user->getFirstName() . '!',
                'confidence' => round($confidence * 100, 1),
                'redirect' => $this->generateUrl('app_dashboard'),
            ]);
            $response->headers->setCookie(
                Cookie::create('BEARER')
                    ->withValue($token)
                    ->withExpires(time() + 3600)
                    ->withPath('/')
                    ->withHttpOnly(true)
                    ->withSameSite('lax')
            );

            return $response;
        } catch (\Exception $e) {
            $this->logger->error('Face login failed: ' . $e->getMessage());

            $userMessage = $e->getMessage();
            if (str_contains($userMessage, 'UnsupportedFeature') || str_contains($userMessage, 'facerecognition')) {
                $userMessage = 'Azure Face Recognition access not yet approved. Apply at https://aka.ms/facerecognition';
            }

            return $this->json([
                'success' => false,
                'message' => $userMessage,
            ], 500);
        }
    }
}
