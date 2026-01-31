<?php

namespace App\Enum;

enum TransactionStatus: string
{
    case COMPLETED = 'Completed';
    case PENDING = 'Pending';
}
