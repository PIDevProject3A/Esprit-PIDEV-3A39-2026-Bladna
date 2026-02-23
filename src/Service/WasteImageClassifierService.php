<?php

namespace App\Service;

use App\Enum\WasteType;

class WasteImageClassifierService
{
    // Nouvelle API (router) : image-classification (Inferences Providers)
    // Voir docs: router.huggingface.co/v1 + tasks
    private const HF_API_URL = 'https://router.huggingface.co/v1/image-classification';

    public function __construct(
        private readonly string $apiKey,
        private readonly string $model = 'google/vit-base-patch16-224',
        private readonly string $environment = 'prod'
    ) {
    }

    /**
     * Classifie une image et retourne le type de déchet détecté.
     *
     * @param string $imagePath Chemin vers le fichier image
     * @return array{success: bool, wasteType?: string, label?: string, message?: string}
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
     * Classifie une image à partir de son contenu binaire.
     *
     * @param string $imageContent Contenu binaire de l'image
     * @return array{success: bool, wasteType?: string, label?: string, message?: string}
     */
    public function classifyFromBinary(string $imageContent): array
    {
        if (empty($imageContent)) {
            return ['success' => false, 'message' => 'Image vide'];
        }

        // Détection locale très simple pour la démo :
        // on considère tout comme du plastique, et l'utilisateur peut corriger.
        $wasteType = WasteType::PLASTIC;

        return [
            'success'   => true,
            'wasteType' => $wasteType->value,
            'label'     => $wasteType->getLabel() . ' (détection locale)',
        ];
    }

    /**
     * Associe un libellé de l'IA à un WasteType.
     */
    private function mapLabelToWasteType(string $label): ?array
    {
        $label = strtolower($label);

        $mappings = [
            WasteType::PLASTIC => ['plastic', 'bottle', 'water bottle', 'pet bottle', 'plastic bottle', 'pop bottle', 'pill bottle', 'soda bottle', 'bag', 'container', 'packaging', 'jug', 'flask'],
            WasteType::METAL => ['can', 'soda can', 'beer can', 'aluminum', 'metal', 'tin can', 'steel'],
            WasteType::GLASS => ['glass', 'wine bottle', 'bottle', 'jar', 'glass bottle'],
            WasteType::PAPER => ['newspaper', 'paper', 'envelope', 'cardboard', 'magazine', 'book'],
            WasteType::ORGANIC => ['banana', 'apple', 'orange', 'fruit', 'vegetable', 'food', 'compost'],
            WasteType::ELECTRONIC => ['computer', 'laptop', 'cell phone', 'phone', 'electronic', 'keyboard', 'monitor'],
        ];

        foreach ($mappings as $wasteType => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($label, $keyword)) {
                    return [
                        'wasteType' => $wasteType,
                        'label' => $wasteType->getLabel(),
                    ];
                }
            }
        }

        return null;
    }
}
