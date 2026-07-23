<?php

namespace App\Modules\Campaign\Jobs;

use App\Modules\Campaign\Enums\CampaignContactStatus;
use App\Modules\Campaign\Enums\CampaignStatus;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\Campaign\Models\CampaignContact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class DispatchCampaignBatchJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $batchSize = 500;

    public function __construct(
        public int $campaignId
    ) {}

    public function handle(): void
    {
        /** @var Campaign|null $campaign */
        $campaign = Campaign::find($this->campaignId);

        if (!$campaign || $campaign->status !== CampaignStatus::RUNNING) {
            return;
        }

        // Chunk pending campaign contacts in groups of $batchSize
        CampaignContact::where('campaign_id', $this->campaignId)
            ->where('queue_status', CampaignContactStatus::PENDING->value)
            ->chunkById($this->batchSize, function ($contacts) {
                $contactIds = $contacts->pluck('contact_id')->toArray();
                $campaignContactIds = $contacts->pluck('id')->toArray();

                if (empty($contactIds)) {
                    return;
                }

                // Mark queue status as queued atomically
                CampaignContact::whereIn('id', $campaignContactIds)
                    ->update([
                        'queue_status' => CampaignContactStatus::QUEUED->value,
                        'updated_at' => now(),
                    ]);

                // Dispatch worker batch job
                SendCampaignBatchJob::dispatch(
                    $this->campaignId,
                    $campaignContactIds
                );
            });
    }
}
