<?php

namespace App\Modules\Automation\Enums;

enum NodeType: string
{
    case START = 'start';
    case SEND_TEMPLATE = 'send_template';
    case SEND_MESSAGE = 'send_message';
    case WAIT = 'wait';
    case CONDITION = 'condition';
    case DELAY = 'delay';
    case SEND_ZOOM = 'send_zoom';
    case PAYMENT = 'payment';
    case EMAIL = 'email';
    case END = 'end';
}
