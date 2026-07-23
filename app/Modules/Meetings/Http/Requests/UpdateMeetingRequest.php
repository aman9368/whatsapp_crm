<?php

namespace App\Modules\Meetings\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMeetingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'topic'             => ['sometimes', 'string', 'max:255'],
            'agenda'            => ['nullable', 'string', 'max:2000'],
            'description'       => ['nullable', 'string', 'max:2000'],
            'password'          => ['nullable', 'string', 'max:32'],
            'timezone'          => ['nullable', 'string', 'max:64'],
            'start_time'        => ['sometimes', 'date'],
            'duration'          => ['sometimes', 'integer', 'min:5', 'max:1440'],
            'waiting_room'      => ['nullable', 'boolean'],
            'host_video'        => ['nullable', 'boolean'],
            'participant_video' => ['nullable', 'boolean'],
            'join_before_host'  => ['nullable', 'boolean'],
            'recording_enabled' => ['nullable', 'boolean'],
            'status'            => ['sometimes', 'string', 'in:scheduled,started,ended,cancelled'],
        ];
    }
}
