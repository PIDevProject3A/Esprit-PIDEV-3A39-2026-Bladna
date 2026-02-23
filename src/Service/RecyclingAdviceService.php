<?php

namespace App\Service;

use App\Enum\WasteType;

class RecyclingAdviceService
{
    public function getAdvice(WasteType $wasteType): array
    {
        $advice = [
            'plastic' => [
                'title' => 'Conseils de recyclage - Plastique',
                'steps' => [
                    'Tri sélectif' => 'Utilisez une poubelle jaune ou un bac spécifique pour le plastique',
                    'Contenants' => 'Triez les emballages (bouteilles, flacons, barquettes) des autres déchets',
                    'Vider' => 'Videz complètement les contenants avant de les trier',
                    'Imbriquer' => 'Ne pas imbriquer les emballages (ex: ne pas mettre une bouteille dans une autre)',
                    'Déchets spéciaux' => 'Les sacs plastique et films doivent aller en points de dépôt en magasin',
                    'Points de centre' => 'Pour les plastiques spéciaux, consultez votre centre de recyclage local',
                ],
                'important' => '🔴 Important: Ne mélangez pas les plastiques souples avec les rigides',
                'tips' => 'Conseil: Rincez vos bouteilles pour éviter les contaminations',
            ],
            'glass' => [
                'title' => 'Conseils de recyclage - Verre',
                'steps' => [
                    'Contenants' => 'Triez tous les contenants en verre (bouteilles, pots, bocaux)',
                    'Étiquettes' => 'Retirez les étiquettes en papier si possible',
                    'Bouchons' => 'Enlevez les bouchons et les capsules (même s\'ils sont en métal)',
                    'Dépôt' => 'Déposez le verre dans des contenants spécifiques au verre',
                    'Intégrité' => 'Assurez-vous que le verre n\'est pas cassé avant de le mettre',
                    'Accessibilité' => 'Vous pouvez aussi apporter le verre aux points d\'apport volontaire (PAV)',
                ],
                'important' => '🔴 Important: Ne pas mélanger le verre avec d\'autres déchets',
                'tips' => 'Conseil: Le verre est 100% recyclable, il n\'y a aucune limite',
            ],
            'metal' => [
                'title' => 'Conseils de recyclage - Métal',
                'steps' => [
                    'Boîtes' => 'Triez les boîtes de conserve, canettes de boisson',
                    'Contenants' => 'Les bidons et flacons métalliques peuvent aussi être recyclés',
                    'Nettoyage' => 'Rincez les contenants pour éliminer les résidus',
                    'Aplatir' => 'Vous pouvez aplatir les canettes pour gagner de la place',
                    'Magnétique' => 'Les métaux magnétiques (acier) se séparent automatiquement des autres',
                    'Dépôt' => 'Déposez dans la poubelle jaune, bac à tri ou conteneur spécifique',
                ],
                'important' => '🔴 Important: Le métal se recycle à l\'infini sans perdre ses propriétés',
                'tips' => 'Conseil: Les canettes représentent 40% du recyclage des métaux',
            ],
            'paper' => [
                'title' => 'Conseils de recyclage - Papier',
                'steps' => [
                    'Journaux' => 'Triez journaux, magazines, dépliants publicitaires',
                    'Cartons' => 'Emballages en carton, boîtes plates, papier d\'emballage',
                    'Cahiers' => 'Cahiers, blocs-notes, enveloppes (sans fenêtre plastique)',
                    'Plier' => 'Pliez les cartons pour gagner de la place',
                    'Humidité' => 'Gardez le papier au sec autant que possible',
                    'Contaminants' => 'Retirez les éléments non-papier (adhésifs, plastique)',
                ],
                'important' => '🔴 Important: Le papier mouillé ou gras ne peut pas être recyclé',
                'tips' => 'Conseil: Le papier se recycle environ 5-7 fois avant de se dégrader',
            ],
            'organic' => [
                'title' => 'Conseils de recyclage - Déchets Organiques',
                'steps' => [
                    'Fruits & légumes' => 'Épluchures, fruits abîmés, légumes avariés',
                    'Restes' => 'Restes de repas, pain rassis, coquilles d\'œuf',
                    'Plantes' => 'Feuilles, herbe coupée, fleurs fanées',
                    'Filtres à café' => 'Filtres à café et sachets de thé (sans agrafes)',
                    'Compostage' => 'Le compostage est la meilleure option pour les déchets organiques',
                    'Conteneur' => 'Ou déposez dans un bac spécifique pour compostage collectif',
                ],
                'important' => '🔴 Important: Évitez la viande, le poisson et les produits laitiers en compostage domestique',
                'tips' => 'Conseil: Le compost fait d\'excellents engrais naturels pour le jardin',
            ],
            'electronic' => [
                'title' => 'Conseils de recyclage - Déchets Électroniques',
                'steps' => [
                    'Téléphones' => 'Vieux téléphones, tablettes, ordinateurs portables',
                    'Électroménager' => 'Petits appareils: cafetière, grille-pain, ventilateur',
                    'Accessoires' => 'Chargeurs, câbles, écouteurs, batteries',
                    'Préparation' => 'Effacez vos données avant de recycler (téléphones, ordinateurs)',
                    'Magasins' => 'Beaucoup de magasins reprennent vos anciens appareils',
                    'Éco-organismes' => 'Contactez les éco-organismes agréés ou déchetteries spécialisées',
                ],
                'important' => '🔴 Important: Les DEEE contiennent souvent des matériaux précieux et toxiques',
                'tips' => 'Conseil: Ne jetez JAMAIS les appareils électroniques à la poubelle',
            ],
        ];

        $key = $wasteType->value;

        return $advice[$key] ?? [
            'title' => 'Conseils de recyclage - Général',
            'steps' => [
                'Tri' => 'Commencez par identifier le type de déchet',
                'Classement' => 'Séparez les matériaux recyclables des non-recyclables',
                'Dépôt' => 'Apportez à votre centre de recyclage local',
                'Vérification' => 'Vérifiez les instructions locales de recyclage',
            ],
            'important' => 'Contactez votre centre de recyclage local pour les spécificités',
            'tips' => 'Chaque région a ses propres règles de recyclage',
        ];
    }

    /**
     * Get all available advice
     */
    public function getAllAdvice(): array
    {
        $allAdvice = [];
        foreach (WasteType::cases() as $type) {
            $allAdvice[$type->value] = $this->getAdvice($type);
        }
        return $allAdvice;
    }
}
