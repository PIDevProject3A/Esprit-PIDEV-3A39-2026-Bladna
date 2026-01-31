<?php

namespace App\Enum;

enum BuyerType: string
{
    case PLASTIC = 'Plastic';
    case METAL = 'Metal';
    case MIXED = 'Mixed';
}
