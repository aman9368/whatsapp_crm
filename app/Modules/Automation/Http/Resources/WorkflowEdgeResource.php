<?php

namespace App\Modules\Automation\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkflowEdgeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'workflow_id'     => $this->workflow_id,
            'source_node_id'  => $this->source_node_id,
            'target_node_id'  => $this->target_node_id,
            'condition_type'  => $this->condition_type->value,
            'condition_value' => $this->condition_value,
        ];
    }
}
