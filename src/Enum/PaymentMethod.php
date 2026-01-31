<?php

namespace App\Enum;

enum PaymentMethod: string
{
    case CREDIT_CARD = 'Credit Card';
    case PAYPAL = 'PayPal';
    case CASH = 'Cash';
}
