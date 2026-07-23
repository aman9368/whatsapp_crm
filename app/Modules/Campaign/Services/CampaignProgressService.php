<?php

namespace App\Modules\Campaign\Services;

use App\Modules\Campaign\Enums\CampaignLogLevel;
use App\Modules\Campaign\Enums\CampaignStatus;
use App\Modules\Campaign\Events\CampaignCompleted;
use App\Modules\Campaign\Events\CampaignProgressUpdated;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\Campaign\Models\CampaignLog;
use Illuminate\Support\Facades\DB;

class CampaignProgressService
{
    public function updateProgress(int $campaignId, int $successCount, int $failCount): void
    {
        $processedCount = $successCount + $failCount;

        if ($processedCount <= 0) {
            return;
        }

        // Atomic DB increments
        DB::table('campaigns')
            ->where('id', $campaignId)
            ->update([
                'processed_contacts' => DB::raw("processed_contacts + {$processedCount}"),
                'successful_contacts' => DB::raw("successful_contacts + {$successCount}"),
                'failed_contacts' => DB::raw("failed_contacts + {$failCount}"),
                'updated_at' => now(),
            ]);

        /** @var Campaign|null $campaign */
        $campaign = Campaign::find($campaignId);
        if (!$campaign) {
            return;
        }

        event(new CampaignProgressUpdated($campaign));

        // Check completion condition
        if ($campaign->processed_contacts >= $campaign->total_contacts && $campaign->status === CampaignStatus::RUNNING) {
            $campaign->update([
                'status' => CampaignStatus::COMPLETED,
                'completed_at' => now(),
            ]);

            CampaignLog::create([
                'campaign_id' => $campaign->id,
                'level' => CampaignLogLevel::INFO,
                'action' => 'COMPLETED',
                'message' => "Campaign completed successfully. Total processed: {$campaign->processed_contacts}.",
            ]);

            event(new CampaignCompleted($campaign));
        }
    }
}
