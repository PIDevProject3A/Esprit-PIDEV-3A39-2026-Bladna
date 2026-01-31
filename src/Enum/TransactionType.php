<?php

namespace App\Enum;

enum TransactionType: string
{
    case SALE = 'Sale';
    case DONATION = 'Donation';
}
