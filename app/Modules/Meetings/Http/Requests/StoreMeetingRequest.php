<?php

namespace App\Modules\Meetings\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMeetingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'meeting_account_id' => ['required', 'integer', 'exists:meeting_accounts,id'],
            'provider'           => ['required', 'string', 'in:zoom,google_meet,teams,webex'],
            'topic'              => ['required', 'string', 'max:255'],
            'agenda'             => ['nullable', 'string', 'max:2000'],
            'description'        => ['nullable', 'string', 'max:2000'],
            'password'           => ['nullable', 'string', 'max:32'],
            'timezone'           => ['nullable', 'string', 'max:64'],
            'start_time'         => ['required', 'date', 'after:now'],
            'duration'           => ['required', 'integer', 'min:5', 'max:1440'],
            'waiting_room'       => ['nullable', 'boolean'],
            'host_video'         => ['nullable', 'boolean'],
            'participant_video'  => ['nullable', 'boolean'],
            'join_before_host'   => ['nullable', 'boolean'],
            'recording_enabled'  => ['nullable', 'boolean'],
            'participants'       => ['nullable', 'array'],
            'participants.*.name'=> ['required_with:participants', 'string', 'max:191'],
            'participants.*.email'=> ['nullable', 'email', 'max:191'],
        ];
    }
}
