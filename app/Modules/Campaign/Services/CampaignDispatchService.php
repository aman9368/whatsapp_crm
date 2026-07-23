<?php

namespace App\Modules\Campaign\Services;

use App\Modules\Campaign\Enums\CampaignLogLevel;
use App\Modules\Campaign\Enums\CampaignStatus;
use App\Modules\Campaign\Events\CampaignStarted;
use App\Modules\Campaign\Jobs\RunCampaignJob;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\Campaign\Models\CampaignLog;

class CampaignDispatchService
{
    public function __construct(
        protected CampaignValidator $validator
    ) {}

    /**
     * Initiate a campaign run.
     *
     * Sets status to BUILDING_AUDIENCE immediately (visible to admin in UI),
     * then dispatches RunCampaignJob which will:
     *   1. Build the deduplicated audience snapshot (SQL DISTINCT INSERT)
     *   2. Transition to RUNNING
     *   3. Fan-out batch worker jobs
     *
     * We use BUILDING_AUDIENCE as the intermediate status so the UI can
     * display a meaningful state instead of flickering between draft→running.
     */
    public function runCampaign(Campaign $campaign): void
    {
        $this->validator->validateForRun($campaign);

        // Immediately update status so the UI reflects the in-progress state
        $campaign->update(['status' => CampaignStatus::BUILDING_AUDIENCE]);

        CampaignLog::create([
            'campaign_id' => $campaign->id,
            'level'       => CampaignLogLevel::INFO,
            'action'      => 'RUN_INITIATED',
            'message'     => "Campaign run initiated. Building audience from selected broadcast lists.",
        ]);

        event(new CampaignStarted($campaign));

        // Dispatch the master orchestrator job to the default queue
        RunCampaignJob::dispatch($campaign->id);
    }
}
