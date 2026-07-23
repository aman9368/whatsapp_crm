<?php

namespace App\Modules\Campaign\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CampaignProgressResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource['campaign_id'] ?? $this->id,
            'status' => $this->resource['status'] ?? $this->status->value,
            'total_contacts' => $this->resource['total_contacts'] ?? $this->total_contacts,
            'processed_contacts' => $this->resource['processed_contacts'] ?? $this->processed_contacts,
            'successful_contacts' => $this->resource['successful_contacts'] ?? $this->successful_contacts,
            'failed_contacts' => $this->resource['failed_contacts'] ?? $this->failed_contacts,
            'progress_percentage' => $this->resource['progress_percentage'] ?? $this->progress_percentage,
            'success_rate' => $this->resource['success_rate'] ?? 0.0,
            'delivery_rate' => $this->resource['delivery_rate'] ?? 0.0,
            'read_rate' => $this->resource['read_rate'] ?? 0.0,
        ];
    }
}
