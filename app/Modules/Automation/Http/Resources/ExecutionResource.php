<?php

namespace App\Modules\Automation\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExecutionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'workflow_id'     => $this->workflow_id,
            'contact_id'      => $this->contact_id,
            'current_node_id' => $this->current_node_id,
            'status'          => $this->status->value,
            'context_data'    => $this->context_data,
            'started_at'      => $this->started_at?->toIso8601String(),
            'completed_at'    => $this->completed_at?->toIso8601String(),
            'failed_at'       => $this->failed_at?->toIso8601String(),
        ];
    }
}
