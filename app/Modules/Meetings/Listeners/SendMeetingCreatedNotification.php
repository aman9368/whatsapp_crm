<?php

namespace App\Modules\Meetings\Listeners;

use App\Modules\Meetings\Events\MeetingCreated;
use App\Modules\Meetings\Jobs\SendMeetingNotificationJob;

class SendMeetingCreatedNotification
{
    public function handle(MeetingCreated $event): void
    {
        SendMeetingNotificationJob::dispatch($event->meeting, 'created');
    }
}
