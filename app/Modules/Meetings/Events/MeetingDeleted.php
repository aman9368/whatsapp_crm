<?php

namespace App\Modules\Meetings\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MeetingDeleted
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public int $meetingId,
        public int|string $businessId
    ) {}
}
