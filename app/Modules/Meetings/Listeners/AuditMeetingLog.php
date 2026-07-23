<?php

namespace App\Modules\Meetings\Listeners;

use App\Modules\Meetings\Events\MeetingUpdated;
use App\Modules\Meetings\Models\MeetingLog;

class AuditMeetingLog
{
    public function handle(MeetingUpdated $event): void
    {
        MeetingLog::create([
            'meeting_id'  => $event->meeting->id,
            'business_id' => $event->meeting->business_id,
            'provider'    => $event->meeting->provider,
            'action'      => 'meeting_updated_event',
            'status_code' => 200,
        ]);
    }
}
