<?php

namespace App\Enum;

enum EventStatus: string
{
    case PLANNED = 'Planned';
    case COMPLETED = 'Completed';
}
