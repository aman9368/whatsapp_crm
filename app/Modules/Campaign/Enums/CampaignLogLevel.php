<?php

namespace App\Modules\Campaign\Enums;

enum CampaignLogLevel: string
{
    case INFO = 'info';
    case WARNING = 'warning';
    case ERROR = 'error';
    case DEBUG = 'debug';
}
