<?php

namespace App\Service;

use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Configuration\Configuration;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class CloudinaryService
{
    public function __construct(
        private string $cloudName,
        private string $apiKey,
        private string $apiSecret
    ) {
        Configuration::instance([
            'cloud' => [
                'cloud_name' => $cloudName,
                'api_key' => $apiKey,
                'api_secret' => $apiSecret,
            ],
            'url' => ['secure' => true],
        ]);
    }

    /**
     * Upload une image vers Cloudinary et retourne l'URL sécurisée.
     */
    public function upload(UploadedFile $file, string $folder = 'events'): ?string
    {
        if ($this->cloudName === '' || $this->apiKey === '' || $this->apiSecret === '') {
            return null;
        }
        if (!$file->isValid()) {
            return null;
        }
        $path = $file->getRealPath();
        if ($path === false) {
            return null;
        }
        try {
            $uploadApi = new UploadApi();
            $response = $uploadApi->upload($path, [
                'folder' => $folder,
                'resource_type' => 'image',
            ]);
            return $response['secure_url'] ?? null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
