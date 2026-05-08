<?php

namespace App\Service;

use App\Enum\WasteType;

class WasteImageClassifierService
{
    private const ROBOFLOW_MODEL_ID = "garbage-classification-3";
    private const ROBOFLOW_VERSION = "2";

    public function __construct(
        private readonly string $apiKey,
        private readonly string $model = '',
        private readonly string $environment = 'prod'
    ) {
    }

    /**
     * Classifie une image et retourne le type de déchet détecté.
     */
    public function classifyFromFile(string $imagePath): array
    {
        if (!file_exists($imagePath) || !is_readable($imagePath)) {
            return ['success' => false, 'message' => 'Image introuvable ou illisible'];
        }

        $imageContent = file_get_contents($imagePath);
        return $this->classifyFromBinary($imageContent);
    }

    /**
     * Classifie une image à partir de son contenu binaire en utilisant Roboflow.
     */
    public function classifyFromBinary(string $imageContent): array
    {
        if (empty($imageContent)) {
            return ['success' => false, 'message' => 'Image vide'];
        }

        try {
            // Utilisation de la clé API injectée via le constructeur
            $apiUrl = "https://detect.roboflow.com/" . self::ROBOFLOW_MODEL_ID . "/" . self::ROBOFLOW_VERSION . "?api_key=" . $this->apiKey;
            
            $base64Image = base64_encode($imageContent);

            $ch = curl_init($apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $base64Image);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/x-www-form-urlencoded'
            ]);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

            $response = curl_exec($ch);
            $err = curl_error($ch);
            curl_close($ch);

            if ($err) {
                return ['success' => false, 'message' => 'Erreur de connexion Roboflow : ' . $err];
            }

            $data = json_decode($response, true);

            if (isset($data['predictions']) && !empty($data['predictions'])) {
                usort($data['predictions'], fn($a, $b) => $b['confidence'] <=> $a['confidence']);
                
                $prediction = $data['predictions'][0];
                $label = $prediction['class'];
                $confidence = round($prediction['confidence'] * 100, 1);

                $mapping = $this->mapLabelToWasteType($label);
                if ($mapping) {
                    return [
                        'success'   => true,
                        'wasteType' => $mapping['wasteType']->value,
                        'label'     => $mapping['label'] . " ($confidence%)",
                    ];
                }
            }

            return ['success' => false, 'message' => 'Aucun déchet reconnu par Roboflow'];

        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Erreur technique : ' . $e->getMessage()];
        }
    }

    private function mapLabelToWasteType(string $label): ?array
    {
        $label = strtolower($label);

        $mappings = [
            WasteType::PLASTIC->value => ['plastic', 'pet', 'polyethylene', 'bottle'],
            WasteType::METAL->value => ['metal', 'can', 'aluminum', 'tin', 'steel'],
            WasteType::GLASS->value => ['glass', 'bottle', 'jar'],
            WasteType::PAPER->value => ['paper', 'cardboard', 'carton'],
            WasteType::ORGANIC->value => ['organic', 'food', 'vegetable', 'fruit'],
            WasteType::ELECTRONIC->value => ['electronic', 'battery', 'e-waste'],
        ];

        foreach ($mappings as $typeValue => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($label, $keyword)) {
                    $wasteType = WasteType::from($typeValue);
                    return [
                        'wasteType' => $wasteType,
                        'label' => $wasteType->getLabel(),
                    ];
                }
            }
        }

        return [
            'wasteType' => WasteType::PLASTIC,
            'label' => ucfirst($label),
        ];
    }
}
