<?php

namespace App\Service;

use App\Enum\WasteType;
use App\Enum\CollectionStatus;

class WasteCollectionSessionAdapter
{
    public int $id;
    public ?string $location;
    public ?WasteType $wasteType;
    public ?float $quantity;
    public ?string $unit;
    public ?\DateTimeInterface $collectionDate;
    public ?string $gpsLocation;
    public ?CollectionStatus $status;
    public ?string $description;
    public ?\DateTimeInterface $createdAt;
    public ?\DateTimeInterface $updatedAt;
    public $collector = null;

    public static function fromArray(array $data): self
    {
        $adapter = new self();
        $adapter->id = $data['id'] ?? 0;
        $adapter->location = $data['location'] ?? null;
        
        if (isset($data['wasteType'])) {
            $adapter->wasteType = $data['wasteType'] instanceof WasteType 
                ? $data['wasteType'] 
                : WasteType::from($data['wasteType']);
        }
        
        $adapter->quantity = $data['quantity'] ?? null;
        $adapter->unit = $data['unit'] ?? 'kg';
        
        if (isset($data['collectionDate'])) {
            $adapter->collectionDate = $data['collectionDate'] instanceof \DateTimeInterface 
                ? $data['collectionDate'] 
                : new \DateTime($data['collectionDate']);
        }
        
        $adapter->gpsLocation = $data['gpsLocation'] ?? null;
        
        if (isset($data['status'])) {
            $adapter->status = $data['status'] instanceof CollectionStatus 
                ? $data['status'] 
                : CollectionStatus::from($data['status']);
        }
        
        $adapter->description = $data['description'] ?? null;
        
        if (isset($data['createdAt'])) {
            $adapter->createdAt = $data['createdAt'] instanceof \DateTimeInterface 
                ? $data['createdAt'] 
                : new \DateTime($data['createdAt']);
        } else {
            $adapter->createdAt = new \DateTime();
        }
        
        $adapter->updatedAt = isset($data['updatedAt']) ? new \DateTime($data['updatedAt']) : null;
        $adapter->collector = $data['collector'] ?? null;
        
        return $adapter;
    }
    
    public function getStatusLabel(): string
    {
        return $this->status?->getLabel() ?? '';
    }
    
    public function getWasteTypeLabel(): string
    {
        return $this->wasteType?->getLabel() ?? '';
    }
}
