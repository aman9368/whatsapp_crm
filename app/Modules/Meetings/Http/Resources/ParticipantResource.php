<?php

namespace App\Modules\Meetings\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParticipantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'email'             => $this->email,
            'role'              => $this->role,
            'join_time'         => $this->join_time?->toIso8601String(),
            'leave_time'        => $this->leave_time?->toIso8601String(),
            'duration'          => $this->duration,
            'attendance_status' => $this->attendance_status,
        ];
    }
}
