<?php

namespace App\Enum;

enum EventStatus: string
{
    case FREE = 'Free';
    case PAID = 'Paid';
    case PLANNED = 'Planned';
    case COMPLETED = 'Completed';
}
