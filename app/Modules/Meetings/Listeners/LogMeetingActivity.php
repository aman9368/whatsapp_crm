<?php

namespace App\Modules\Meetings\Listeners;

use App\Modules\Meetings\Events\MeetingCreated;
use App\Modules\Meetings\Models\MeetingLog;

class LogMeetingActivity
{
    public function handle(MeetingCreated $event): void
    {
        MeetingLog::create([
            'meeting_id'  => $event->meeting->id,
            'business_id' => $event->meeting->business_id,
            'provider'    => $event->meeting->provider,
            'action'      => 'meeting_created_event',
            'status_code' => 200,
        ]);
    }
}
