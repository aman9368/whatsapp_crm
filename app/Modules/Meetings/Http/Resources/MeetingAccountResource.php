<?php

namespace App\Modules\Meetings\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MeetingAccountResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                  => $this->id,
            'business_id'         => $this->business_id,
            'provider'            => $this->provider,
            'provider_account_id' => $this->provider_account_id,
            'email'               => $this->email,
            'display_name'        => $this->display_name,
            'status'              => $this->status,
            'last_synced_at'      => $this->last_synced_at?->toIso8601String(),
            'created_at'          => $this->created_at?->toIso8601String(),
        ];
    }
}
