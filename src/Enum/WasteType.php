<?php

namespace App\Enum;

enum WasteType: string
{
    case PLASTIC = 'Plastic';
    case METAL = 'Metal';
    case GLASS = 'Glass';
    case OTHER = 'Other';
}
