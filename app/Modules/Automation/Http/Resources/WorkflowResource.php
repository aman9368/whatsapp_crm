<?php

namespace App\Modules\Automation\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkflowResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'status'      => $this->status->value,
            'version'     => $this->version,
            'nodes'       => WorkflowNodeResource::collection($this->whenLoaded('nodes')),
            'edges'       => WorkflowEdgeResource::collection($this->whenLoaded('edges')),
            'created_at'  => $this->created_at->toIso8601String(),
            'updated_at'  => $this->updated_at->toIso8601String(),
        ];
    }
}
