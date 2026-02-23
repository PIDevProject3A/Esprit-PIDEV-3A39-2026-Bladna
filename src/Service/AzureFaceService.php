<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class AzureFaceService
{
    private string $apiKey;
    private string $endpoint;
    private string $personGroupId;

    public function __construct(
        private HttpClientInterface $httpClient,
        string $azureFaceApiKey,
        string $azureFaceEndpoint,
        string $azureFacePersonGroupId
    ) {
        $this->apiKey = $azureFaceApiKey;
        $this->endpoint = rtrim($azureFaceEndpoint, '/');
        $this->personGroupId = $azureFacePersonGroupId;
    }

    /**
     * Create the PersonGroup (call once during setup).
     */
    public function createPersonGroup(): void
    {
        $response = $this->httpClient->request('PUT', $this->endpoint . '/face/v1.0/persongroups/' . $this->personGroupId, [
            'headers' => $this->headers(),
            'json' => [
                'name' => 'Bladna Users',
                'recognitionModel' => 'recognition_04',
            ],
        ]);
        $this->checkResponse($response);
    }

    /**
     * Create a Person inside the PersonGroup.
     * Returns the new personId.
     */
    public function createPerson(string $name): string
    {
        $this->ensurePersonGroupExists();

        $response = $this->httpClient->request('POST', $this->endpoint . '/face/v1.0/persongroups/' . $this->personGroupId . '/persons', [
            'headers' => $this->headers(),
            'json' => [
                'name' => $name,
            ],
        ]);

        $data = $this->checkResponse($response);

        return $data['personId'];
    }

    /**
     * Add a face image (binary) to an existing Person.
     */
    public function addFaceToPerson(string $personId, string $imageBinary): array
    {
        $response = $this->httpClient->request('POST', $this->endpoint . '/face/v1.0/persongroups/' . $this->personGroupId . '/persons/' . $personId . '/persistedfaces', [
            'headers' => [
                'Ocp-Apim-Subscription-Key' => $this->apiKey,
                'Content-Type' => 'application/octet-stream',
            ],
            'query' => [
                'detectionModel' => 'detection_03',
            ],
            'body' => $imageBinary,
        ]);

        return $this->checkResponse($response);
    }

    /**
     * Train the PersonGroup after adding faces.
     */
    public function trainPersonGroup(): void
    {
        $response = $this->httpClient->request('POST', $this->endpoint . '/face/v1.0/persongroups/' . $this->personGroupId . '/train', [
            'headers' => $this->headers(),
        ]);
        $this->checkResponse($response);
    }

    /**
     * Get training status.
     */
    public function getTrainingStatus(): array
    {
        $response = $this->httpClient->request('GET', $this->endpoint . '/face/v1.0/persongroups/' . $this->personGroupId . '/training', [
            'headers' => $this->headers(),
        ]);

        return $this->checkResponse($response);
    }

    /**
     * Detect face(s) in an image (binary).
     * Returns an array of detected faces with faceId.
     */
    public function detectFace(string $imageBinary): array
    {
        $response = $this->httpClient->request('POST', $this->endpoint . '/face/v1.0/detect', [
            'headers' => [
                'Ocp-Apim-Subscription-Key' => $this->apiKey,
                'Content-Type' => 'application/octet-stream',
            ],
            'query' => [
                'returnFaceId' => 'true',
                'recognitionModel' => 'recognition_04',
                'detectionModel' => 'detection_03',
            ],
            'body' => $imageBinary,
        ]);

        return $this->checkResponse($response);
    }

    /**
     * Identify a faceId against the PersonGroup.
     * Returns candidates with personId and confidence.
     */
    public function identifyFace(string $faceId): array
    {
        $response = $this->httpClient->request('POST', $this->endpoint . '/face/v1.0/identify', [
            'headers' => $this->headers(),
            'json' => [
                'personGroupId' => $this->personGroupId,
                'faceIds' => [$faceId],
                'maxNumOfCandidatesReturned' => 1,
                'confidenceThreshold' => 0.6,
            ],
        ]);

        return $this->checkResponse($response);
    }

    /**
     * Ensure the PersonGroup exists (creates it if not).
     */
    private function ensurePersonGroupExists(): void
    {
        try {
            $response = $this->httpClient->request('GET', $this->endpoint . '/face/v1.0/persongroups/' . $this->personGroupId, [
                'headers' => $this->headers(),
            ]);
            $this->checkResponse($response);
        } catch (\Exception $e) {
            $this->createPersonGroup();
        }
    }

    /**
     * Check response and throw with Azure error details if not successful.
     */
    private function checkResponse($response): array
    {
        $statusCode = $response->getStatusCode();
        $content = $response->getContent(false);

        if ($statusCode >= 400) {
            $errorData = json_decode($content, true);
            $message = $errorData['error']['message'] ?? $content;
            $innerMessage = $errorData['error']['innererror']['message'] ?? '';
            $fullMessage = $innerMessage ?: $message;
            throw new \RuntimeException('Azure Face API error (' . $statusCode . '): ' . $fullMessage);
        }

        if ($statusCode === 202 || empty($content)) {
            return [];
        }

        return json_decode($content, true) ?? [];
    }

    private function headers(): array
    {
        return [
            'Ocp-Apim-Subscription-Key' => $this->apiKey,
            'Content-Type' => 'application/json',
        ];
    }
}
