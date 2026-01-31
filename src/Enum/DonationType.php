<?php

namespace App\Enum;

enum DonationType: string
{
    case MONEY = 'Money';
    case GOODS = 'Goods';
    case SERVICES = 'Services';
}
