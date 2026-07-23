<?php

namespace App\Modules\Campaign\Services;

use App\Modules\Campaign\Enums\CampaignStatus;
use App\Modules\Campaign\Exceptions\InvalidCampaignStateException;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\WhatsApp\Models\WhatsAppTemplate;
use InvalidArgumentException;

class CampaignValidator
{
    /**
     * Validate that a campaign is eligible to be run.
     *
     * Key design change from original:
     * - We NO LONGER check total_contacts > 0 here, because total_contacts
     *   is 0 at creation time and is only set by CampaignAudienceBuilder at run-time.
     * - Instead, we validate that at least one broadcast list is attached.
     *   If the lists are empty, the audience builder will fail gracefully with a log entry.
     */
    public function validateForRun(Campaign $campaign): void
    {
        if ($campaign->status === CampaignStatus::RUNNING) {
            throw new InvalidCampaignStateException("Campaign '{$campaign->name}' is already running.");
        }

        if ($campaign->status === CampaignStatus::BUILDING_AUDIENCE) {
            throw new InvalidCampaignStateException("Campaign '{$campaign->name}' is already building its audience.");
        }

        if ($campaign->status->isEndState()) {
            throw new InvalidCampaignStateException(
                "Campaign cannot be run because it is in a terminal state ({$campaign->status->value})."
            );
        }

        // Validate that at least one broadcast list is selected
        // (replaces the old total_contacts check which was wrong for deferred architecture)
        $listCount = $campaign->broadcastLists()->count();
        if ($listCount === 0) {
            throw new InvalidArgumentException(
                "Campaign '{$campaign->name}' has no broadcast lists attached. "
                . "Please edit the campaign and select at least one Broadcast List."
            );
        }

        /** @var WhatsAppTemplate|null $template */
        $template = $campaign->template;
        if (!$template) {
            throw new InvalidArgumentException("Campaign template is missing or invalid.");
        }

        if (strtoupper($template->status) !== 'APPROVED') {
            throw new InvalidArgumentException(
                "WhatsApp template '{$template->name}' is not APPROVED by Meta. "
                . "Only APPROVED templates can be used for campaigns."
            );
        }
    }

    public function validateTransition(Campaign $campaign, CampaignStatus $targetStatus): void
    {
        if (!$campaign->status->canTransitionTo($targetStatus)) {
            throw new InvalidCampaignStateException(
                "Cannot transition campaign status from '{$campaign->status->value}' to '{$targetStatus->value}'."
            );
        }
    }
}
