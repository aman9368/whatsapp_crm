<?php

namespace App\Modules\Meetings\Enums;

enum MeetingStatus: string
{
    case SCHEDULED = 'scheduled';
    case STARTED = 'started';
    case ENDED = 'ended';
    case CANCELLED = 'cancelled';
}
