<?php

namespace App\Enum;

enum CollectionStatus: string
{
    case PENDING = 'pending';
    case IN_PROGRESS = 'in_progress';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
    
    public function getLabel(): string
    {
        return match($this) {
            self::PENDING => 'En attente',
            self::IN_PROGRESS => 'En cours',
            self::COMPLETED => 'Terminée',
            self::CANCELLED => 'Annulée',
        };
    }
    
    public static function getChoices(): array
    {
        
        return [
            'En attente' => self::PENDING,
            'En cours' => self::IN_PROGRESS,
            'Terminée' => self::COMPLETED,
            'Annulée' => self::CANCELLED,
        ];
    }
    
    public function getColorClass(): string
    {
        return match($this) {
            self::PENDING => 'warning',
            self::IN_PROGRESS => 'info',
            self::COMPLETED => 'success',
            self::CANCELLED => 'danger',
        };
    }
}
