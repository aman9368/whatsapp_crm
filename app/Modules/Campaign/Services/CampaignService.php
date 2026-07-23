<?php

namespace App\Modules\Campaign\Services;

use App\Modules\Campaign\DTOs\CreateCampaignDTO;
use App\Modules\Campaign\DTOs\UpdateCampaignDTO;
use App\Modules\Campaign\Enums\CampaignLogLevel;
use App\Modules\Campaign\Enums\CampaignStatus;
use App\Modules\Campaign\Events\CampaignCancelled;
use App\Modules\Campaign\Events\CampaignCreated;
use App\Modules\Campaign\Events\CampaignPaused;
use App\Modules\Campaign\Events\CampaignResumed;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\Campaign\Models\CampaignContact;
use App\Modules\Campaign\Models\CampaignLog;
use Illuminate\Support\Facades\DB;

class CampaignService
{
    public function __construct(
        protected CampaignValidator $validator
    ) {}

    /**
     * Create a campaign and persist which broadcast lists were selected.
     *
     * Design Decision:
     * - We do NOT populate campaign_contacts here.
     * - campaign_contacts is the execution snapshot and is built by
     *   CampaignAudienceBuilder when the admin clicks "Run Campaign".
     * - total_contacts is set to 0 at creation; updated after audience build.
     */
    public function createCampaign(CreateCampaignDTO $dto): Campaign
    {
        return DB::transaction(function () use ($dto) {
            $status = $dto->scheduledAt ? CampaignStatus::SCHEDULED : CampaignStatus::DRAFT;

            $campaign = Campaign::create([
                'business_id'    => $dto->businessId,
                'name'           => $dto->name,
                'description'    => $dto->description,
                'template_id'    => $dto->templateId,
                'status'         => $status,
                'total_contacts' => 0, // Populated by CampaignAudienceBuilder at run-time
                'scheduled_at'   => $dto->scheduledAt,
                'created_by'     => $dto->createdBy,
            ]);

            // Sync the admin-selected broadcast lists into the pivot table
            $campaign->broadcastLists()->sync($dto->broadcastListIds);

            CampaignLog::create([
                'campaign_id' => $campaign->id,
                'level'       => CampaignLogLevel::INFO,
                'action'      => 'CREATED',
                'message'     => "Campaign '{$campaign->name}' created with "
                    . count($dto->broadcastListIds) . " broadcast list(s). "
                    . "Audience will be built when campaign runs.",
            ]);

            event(new CampaignCreated($campaign));

            return $campaign->fresh(['broadcastLists', 'template']);
        });
    }

    /**
     * Update campaign metadata and/or broadcast list selection.
     * Only DRAFT and SCHEDULED campaigns can be modified.
     */
    public function updateCampaign(Campaign $campaign, UpdateCampaignDTO $dto): Campaign
    {
        return DB::transaction(function () use ($campaign, $dto) {
            if ($campaign->status !== CampaignStatus::DRAFT && $campaign->status !== CampaignStatus::SCHEDULED) {
                throw new \InvalidArgumentException("Only DRAFT or SCHEDULED campaigns can be updated.");
            }

            $updateData = array_filter([
                'name'        => $dto->name,
                'description' => $dto->description,
                'template_id' => $dto->templateId,
                'scheduled_at' => $dto->scheduledAt,
            ], fn($val) => $val !== null);

            if (!empty($updateData)) {
                $campaign->update($updateData);
            }

            // Re-sync selected broadcast lists if provided
            if ($dto->broadcastListIds !== null) {
                $campaign->broadcastLists()->sync($dto->broadcastListIds);

                // Reset the audience snapshot — it must be rebuilt on next run
                CampaignContact::where('campaign_id', $campaign->id)->delete();
                $campaign->update(['total_contacts' => 0]);
            }

            return $campaign->fresh(['broadcastLists', 'template']);
        });
    }

    /**
     * Duplicate a campaign (metadata + broadcast list selection only).
     * Does NOT copy campaign_contacts — the audience is rebuilt at run-time.
     */
    public function duplicateCampaign(Campaign $campaign, int $userId = 1): Campaign
    {
        return DB::transaction(function () use ($campaign, $userId) {
            $newCampaign = Campaign::create([
                'business_id'    => $campaign->business_id,
                'name'           => "Copy of " . $campaign->name,
                'description'    => $campaign->description,
                'template_id'    => $campaign->template_id,
                'status'         => CampaignStatus::DRAFT,
                'total_contacts' => 0,
                'created_by'     => $userId,
            ]);

            // Copy broadcast list selections from source campaign
            $listIds = $campaign->broadcastLists()->pluck('broadcast_lists.id')->toArray();
            $newCampaign->broadcastLists()->sync($listIds);

            CampaignLog::create([
                'campaign_id' => $newCampaign->id,
                'level'       => CampaignLogLevel::INFO,
                'action'      => 'DUPLICATED',
                'message'     => "Campaign duplicated from ID #{$campaign->id} with "
                    . count($listIds) . " broadcast list(s).",
            ]);

            return $newCampaign->fresh(['broadcastLists', 'template']);
        });
    }

    public function pauseCampaign(Campaign $campaign): Campaign
    {
        $this->validator->validateTransition($campaign, CampaignStatus::PAUSED);

        $campaign->update(['status' => CampaignStatus::PAUSED]);

        CampaignLog::create([
            'campaign_id' => $campaign->id,
            'level'       => CampaignLogLevel::INFO,
            'action'      => 'PAUSED',
            'message'     => "Campaign execution paused.",
        ]);

        event(new CampaignPaused($campaign));

        return $campaign;
    }

    public function resumeCampaign(Campaign $campaign): Campaign
    {
        $this->validator->validateTransition($campaign, CampaignStatus::BUILDING_AUDIENCE);

        $campaign->update(['status' => CampaignStatus::BUILDING_AUDIENCE]);

        CampaignLog::create([
            'campaign_id' => $campaign->id,
            'level'       => CampaignLogLevel::INFO,
            'action'      => 'RESUMED',
            'message'     => "Campaign resumed, rebuilding audience snapshot.",
        ]);

        event(new CampaignResumed($campaign));

        return $campaign;
    }

    public function cancelCampaign(Campaign $campaign): Campaign
    {
        $this->validator->validateTransition($campaign, CampaignStatus::CANCELLED);

        $campaign->update([
            'status'       => CampaignStatus::CANCELLED,
            'completed_at' => now(),
        ]);

        CampaignLog::create([
            'campaign_id' => $campaign->id,
            'level'       => CampaignLogLevel::WARNING,
            'action'      => 'CANCELLED',
            'message'     => "Campaign execution cancelled.",
        ]);

        event(new CampaignCancelled($campaign));

        return $campaign;
    }

    public function deleteCampaign(Campaign $campaign): bool
    {
        return $campaign->delete();
    }
}
