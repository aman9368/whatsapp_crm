<?php

namespace App\Modules\Meetings\Enums;

enum MeetingRole: string
{
    case HOST = 'host';
    case COHOST = 'cohost';
    case ATTENDEE = 'attendee';
}
