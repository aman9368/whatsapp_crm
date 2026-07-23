<?php

namespace App\Modules\Automation\Enums;

enum EdgeType: string
{
    case ALWAYS = 'always';
    case ACCEPT = 'accept';
    case REJECT = 'reject';
    case PAYMENT_SUCCESS = 'payment_success';
    case PAYMENT_FAILED = 'payment_failed';
    case CUSTOM = 'custom';
}
