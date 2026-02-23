<?php

namespace App\Service;

class FaceRecognitionManager
{
    public function __construct(
        private AzureFaceService $azureFace,
        private CompreFaceService $compreFace,
        private string $faceProvider,
    ) {
    }

    public function getProvider(): string
    {
        return $this->faceProvider;
    }

    /**
     * Enroll a face for a user.
     *
     * @return string The person/subject ID to store on the User entity
     */
    public function enrollFace(?string $existingPersonId, string $name, int $userId, string $imageBinary): string
    {
        if ($this->faceProvider === 'compreface') {
            $subjectId = 'user_' . $userId;
            $this->compreFace->addSubject($subjectId, $imageBinary);
            return $subjectId;
        }

        // Azure flow: detect → validate → create person → add face → train
        $detected = $this->azureFace->detectFace($imageBinary);
        if (empty($detected)) {
            throw new \RuntimeException('No face detected in the image. Please try again.');
        }
        if (count($detected) > 1) {
            throw new \RuntimeException('Multiple faces detected. Please ensure only your face is visible.');
        }

        $personId = $existingPersonId;
        if (!$personId) {
            $personId = $this->azureFace->createPerson($name);
        }

        $this->azureFace->addFaceToPerson($personId, $imageBinary);
        $this->azureFace->trainPersonGroup();

        return $personId;
    }

    /**
     * Recognize a face from an image.
     *
     * @return array|null ['personId' => string, 'confidence' => float] or null
     */
    public function recognizeFace(string $imageBinary): ?array
    {
        if ($this->faceProvider === 'compreface') {
            return $this->recognizeWithCompreFace($imageBinary);
        }

        return $this->recognizeWithAzure($imageBinary);
    }

    /**
     * Get the minimum confidence threshold for the active provider.
     */
    public function getConfidenceThreshold(): float
    {
        return $this->faceProvider === 'compreface' ? 0.85 : 0.7;
    }

    private function recognizeWithCompreFace(string $imageBinary): ?array
    {
        $result = $this->compreFace->recognize($imageBinary);

        if (empty($result['result'])) {
            return null;
        }

        $bestMatch = null;
        foreach ($result['result'] as $face) {
            if (!empty($face['subjects'])) {
                foreach ($face['subjects'] as $subject) {
                    if (!$bestMatch || $subject['similarity'] > $bestMatch['confidence']) {
                        $bestMatch = [
                            'personId' => $subject['subject'],
                            'confidence' => $subject['similarity'],
                        ];
                    }
                }
            }
        }

        return $bestMatch;
    }

    private function recognizeWithAzure(string $imageBinary): ?array
    {
        $detected = $this->azureFace->detectFace($imageBinary);
        if (empty($detected)) {
            return null;
        }

        $faceId = $detected[0]['faceId'];
        $results = $this->azureFace->identifyFace($faceId);

        if (empty($results) || empty($results[0]['candidates'])) {
            return null;
        }

        $candidate = $results[0]['candidates'][0];
        return [
            'personId' => $candidate['personId'],
            'confidence' => $candidate['confidence'],
        ];
    }
}
