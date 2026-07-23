<?php

namespace App\Modules\Campaign\Events;

use App\Modules\Campaign\Models\Campaign;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CampaignResumed
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Campaign $campaign
    ) {}
}
