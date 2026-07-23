<?php

namespace App\Modules\Campaign\Jobs;

use App\Modules\Campaign\Services\CampaignProgressService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateCampaignProgressJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public int $campaignId,
        public int $successCount,
        public int $failCount
    ) {}

    public function handle(CampaignProgressService $progressService): void
    {
        $progressService->updateProgress(
            $this->campaignId,
            $this->successCount,
            $this->failCount
        );
    }
}
