<?php

namespace App\Modules\Meetings\Enums;

enum MeetingProvider: string
{
    case ZOOM = 'zoom';
    case GOOGLE_MEET = 'google_meet';
    case TEAMS = 'teams';
    case WEBEX = 'webex';

    public function label(): string
    {
        return match($this) {
            self::ZOOM => 'Zoom Meetings',
            self::GOOGLE_MEET => 'Google Meet',
            self::TEAMS => 'Microsoft Teams',
            self::WEBEX => 'Cisco Webex',
        };
    }
}
