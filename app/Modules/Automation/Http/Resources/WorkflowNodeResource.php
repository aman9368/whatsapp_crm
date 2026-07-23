<?php

namespace App\Modules\Automation\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkflowNodeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'workflow_id' => $this->workflow_id,
            'type'        => $this->type->value,
            'label'       => $this->label,
            'config'      => $this->config,
            'pos_x'       => $this->pos_x,
            'pos_y'       => $this->pos_y,
        ];
    }
}
