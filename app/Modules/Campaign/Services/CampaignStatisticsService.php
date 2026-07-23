<?php

namespace App\Modules\Campaign\Services;

use App\Modules\Campaign\Enums\CampaignContactStatus;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\Campaign\Models\CampaignContact;

class CampaignStatisticsService
{
    public function getStatistics(Campaign $campaign): array
    {
        $deliveredCount = CampaignContact::where('campaign_id', $campaign->id)
            ->where('queue_status', CampaignContactStatus::DELIVERED->value)
            ->count();

        $readCount = CampaignContact::where('campaign_id', $campaign->id)
            ->where('queue_status', CampaignContactStatus::READ->value)
            ->count();

        $total = $campaign->total_contacts;
        $processed = $campaign->processed_contacts;
        $successful = $campaign->successful_contacts;
        $failed = $campaign->failed_contacts;

        return [
            'campaign_id' => $campaign->id,
            'name' => $campaign->name,
            'status' => $campaign->status->value,
            'total_contacts' => $total,
            'processed_contacts' => $processed,
            'successful_contacts' => $successful,
            'failed_contacts' => $failed,
            'delivered_contacts' => $deliveredCount,
            'read_contacts' => $readCount,
            'progress_percentage' => $campaign->progress_percentage,
            'success_rate' => $processed > 0 ? round(($successful / $processed) * 100, 2) : 0.0,
            'delivery_rate' => $successful > 0 ? round(($deliveredCount / $successful) * 100, 2) : 0.0,
            'read_rate' => $deliveredCount > 0 ? round(($readCount / $deliveredCount) * 100, 2) : 0.0,
            'started_at' => $campaign->started_at?->toIso8601String(),
            'completed_at' => $campaign->completed_at?->toIso8601String(),
        ];
    }
}
