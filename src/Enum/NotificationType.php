<?php

namespace App\Enum;

enum NotificationType: string
{
    case MESSAGE = 'Message';
    case EVENT_REMINDER = 'Event Reminder';
    case TRANSACTION_UPDATE = 'Transaction Update';
}
