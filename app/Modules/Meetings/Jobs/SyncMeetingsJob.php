<?php

namespace App\Modules\Meetings\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Modules\Meetings\Services\SyncService;

class SyncMeetingsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public ?int $businessId = null
    ) {}

    public function handle(SyncService $syncService): void
    {
        $syncService->syncAllActiveAccounts($this->businessId);
    }
}
