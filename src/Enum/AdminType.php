<?php

namespace App\Enum;

enum AdminType: string
{
    case EVENT_MANAGER = 'Event Manager';
    case USER_MANAGER = 'User Manager';
    case FINANCE_MANAGER = 'Finance Manager';
}
