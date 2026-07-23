<?php

namespace App\Modules\Meetings\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MeetingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'business_id'          => $this->business_id,
            'provider'             => $this->provider,
            'provider_meeting_id'  => $this->provider_meeting_id,
            'provider_uuid'        => $this->provider_uuid,
            'topic'                => $this->topic,
            'agenda'               => $this->agenda,
            'description'          => $this->description,
            'password'             => $this->password,
            'timezone'             => $this->timezone,
            'start_time'           => $this->start_time?->toIso8601String(),
            'duration'             => $this->duration,
            'type'                 => $this->type,
            'join_url'             => $this->join_url,
            'host_url'             => $this->host_url,
            'settings'             => [
                'waiting_room'      => $this->waiting_room,
                'host_video'        => $this->host_video,
                'participant_video' => $this->participant_video,
                'join_before_host'  => $this->join_before_host,
                'recording_enabled' => $this->recording_enabled,
            ],
            'status'               => $this->status,
            'account'              => new MeetingAccountResource($this->whenLoaded('account')),
            'participants'         => ParticipantResource::collection($this->whenLoaded('participants')),
            'last_synced_at'       => $this->last_synced_at?->toIso8601String(),
            'created_at'           => $this->created_at?->toIso8601String(),
            'updated_at'           => $this->updated_at?->toIso8601String(),
        ];
    }
}
