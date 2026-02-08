<?php

namespace App\Enum;

enum WasteType: string
{
    case PLASTIC = 'plastic';
    case PAPER = 'paper';
    case GLASS = 'glass';
    case METAL = 'metal';
    case ORGANIC = 'organic';
    case ELECTRONIC = 'electronic';
    
    
    
    public function getLabel(): string
    {
        return match($this) {
            self::PLASTIC => 'Plastique',
            self::PAPER => 'Papier',
            self::GLASS => 'Verre',
            self::METAL => 'Métal',
            self::ORGANIC => 'Organique',
            self::ELECTRONIC => 'Électronique',
        };
    }
    
    public static function getChoices(): array
    {
        return [
            'Plastique' => self::PLASTIC->value,
            'Papier' => self::PAPER->value,
            'Verre' => self::GLASS->value,
            'Métal' => self::METAL->value,
            'Organique' => self::ORGANIC->value,
            'Électronique' => self::ELECTRONIC->value,
        ];
    }
}
