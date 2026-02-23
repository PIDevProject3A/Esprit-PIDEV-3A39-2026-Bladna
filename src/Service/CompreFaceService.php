<?php

namespace App\Service;

use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\Multipart\FormDataPart;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class CompreFaceService
{
    private string $apiKey;
    private string $baseUrl;

    public function __construct(
        private HttpClientInterface $httpClient,
        string $compreFaceApiKey,
        string $compreFaceBaseUrl,
    ) {
        $this->apiKey = $compreFaceApiKey;
        $this->baseUrl = rtrim($compreFaceBaseUrl, '/');
    }

    /**
     * Add a face for a subject (enrollment).
     */
    public function addSubject(string $subjectId, string $imageBinary): array
    {
        $formData = new FormDataPart([
            'file' => new DataPart($imageBinary, 'image.jpg', 'image/jpeg'),
        ]);

        $headers = $formData->getPreparedHeaders()->toArray();
        $headers['x-api-key'] = $this->apiKey;

        $response = $this->httpClient->request('POST',
            $this->baseUrl . '/api/v1/recognition/faces', [
            'headers' => $headers,
            'query' => ['subject' => $subjectId],
            'body' => $formData->bodyToIterable(),
        ]);

        return $this->checkResponse($response);
    }

    /**
     * Recognize a face against all enrolled subjects.
     */
    public function recognize(string $imageBinary): array
    {
        $formData = new FormDataPart([
            'file' => new DataPart($imageBinary, 'image.jpg', 'image/jpeg'),
        ]);

        $headers = $formData->getPreparedHeaders()->toArray();
        $headers['x-api-key'] = $this->apiKey;

        $response = $this->httpClient->request('POST',
            $this->baseUrl . '/api/v1/recognition/recognize', [
            'headers' => $headers,
            'query' => ['prediction_count' => 1],
            'body' => $formData->bodyToIterable(),
        ]);

        return $this->checkResponse($response);
    }

    /**
     * Delete all faces for a subject.
     */
    public function deleteSubject(string $subjectId): array
    {
        $response = $this->httpClient->request('DELETE',
            $this->baseUrl . '/api/v1/recognition/faces', [
            'headers' => [
                'x-api-key' => $this->apiKey,
            ],
            'query' => ['subject' => $subjectId],
        ]);

        return $this->checkResponse($response);
    }

    private function checkResponse($response): array
    {
        $statusCode = $response->getStatusCode();
        $content = $response->getContent(false);

        if ($statusCode >= 400) {
            $errorData = json_decode($content, true);
            $message = $errorData['message'] ?? $content;
            throw new \RuntimeException('CompreFace API error (' . $statusCode . '): ' . $message);
        }

        if (empty($content)) {
            return [];
        }

        return json_decode($content, true) ?? [];
    }
}
