<?php

namespace App\Enum;

enum UserType: string
{
    case COLLECTOR = 'Collector';
    case BUYER = 'Buyer';
    case DONOR = 'Donor';
}
