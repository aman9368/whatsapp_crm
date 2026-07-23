<?php

namespace App\Modules\Meetings\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Modules\Meetings\Models\Meeting;

class MeetingCancelled
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Meeting $meeting
    ) {}
}
