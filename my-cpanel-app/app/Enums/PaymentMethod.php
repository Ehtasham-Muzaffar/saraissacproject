<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case COD = 'cod';
    case JAZZCASH = 'jazzcash';
    case EASYPAISA = 'easypaisa';
}
