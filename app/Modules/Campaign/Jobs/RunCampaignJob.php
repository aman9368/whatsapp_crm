<?php

namespace App\Modules\Campaign\Jobs;

use App\Modules\Campaign\Enums\CampaignLogLevel;
use App\Modules\Campaign\Enums\CampaignStatus;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\Campaign\Models\CampaignLog;
use App\Modules\Campaign\Services\CampaignAudienceBuilder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * RunCampaignJob
 *
 * Master orchestrator job. Runs on the default queue.
 * Sequence:
 *   1. Build deduplicated audience snapshot via CampaignAudienceBuilder
 *   2. Update campaign status to RUNNING
 *   3. Dispatch DispatchCampaignBatchJob to chunk and fan-out batch workers
 *
 * This job does NOT send any WhatsApp messages itself.
 * It only sets up the data foundation that batch jobs consume.
 */
class RunCampaignJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 10;

    public function __construct(public int $campaignId) {}

    public function handle(CampaignAudienceBuilder $audienceBuilder): void
    {
        /** @var Campaign|null $campaign */
        $campaign = Campaign::with('broadcastLists')->find($this->campaignId);

        if (!$campaign) {
            return;
        }

        // Idempotency: skip if already cancelled or completed
        if ($campaign->status === CampaignStatus::CANCELLED
            || $campaign->status === CampaignStatus::COMPLETED) {
            return;
        }

        CampaignLog::create([
            'campaign_id' => $campaign->id,
            'level'       => CampaignLogLevel::INFO,
            'action'      => 'AUDIENCE_BUILD_STARTED',
            'message'     => "Building deduplicated audience snapshot from "
                . $campaign->broadcastLists->count() . " broadcast list(s).",
        ]);

        try {
            // Step 1: SQL-based deduplicated audience build
            $totalAudience = $audienceBuilder->buildAudience($campaign);

            if ($totalAudience === 0) {
                $campaign->update(['status' => CampaignStatus::FAILED]);

                CampaignLog::create([
                    'campaign_id' => $campaign->id,
                    'level'       => CampaignLogLevel::ERROR,
                    'action'      => 'FAILED',
                    'message'     => "No eligible contacts found in selected broadcast lists. Campaign failed.",
                ]);

                return;
            }

            // Step 2: Transition to RUNNING now that we have a valid audience
            $campaign->update([
                'status'     => CampaignStatus::RUNNING,
                'started_at' => now(),
            ]);

            CampaignLog::create([
                'campaign_id' => $campaign->id,
                'level'       => CampaignLogLevel::INFO,
                'action'      => 'RUNNING',
                'message'     => "Audience built ({$totalAudience} contacts). Dispatching batch workers.",
            ]);

            // Step 3: Fan-out to batch dispatcher
            DispatchCampaignBatchJob::dispatch($campaign->id)
                ->onQueue('whatsapp-campaigns');

        } catch (\Throwable $e) {
            $campaign->update(['status' => CampaignStatus::FAILED]);

            CampaignLog::create([
                'campaign_id' => $campaign->id,
                'level'       => CampaignLogLevel::ERROR,
                'action'      => 'FAILED',
                'message'     => "Audience build failed: " . $e->getMessage(),
            ]);

            throw $e; // Re-throw so Laravel's queue retry mechanism kicks in
        }
    }
}
