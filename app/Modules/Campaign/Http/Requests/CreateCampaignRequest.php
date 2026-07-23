<?php

namespace App\Modules\Campaign\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates campaign creation input.
 *
 * Design Decision:
 * Contact resolution (deduplication from broadcast lists) is intentionally
 * NOT performed here. The HTTP request layer must remain stateless and fast.
 * Contact resolution happens in CampaignAudienceBuilder at queue-job execution
 * time, using a single SQL INSERT...SELECT DISTINCT statement.
 */
class CreateCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'                    => ['required', 'string', 'max:255'],
            'description'             => ['nullable', 'string'],
            'template_id'             => ['required', 'integer', 'exists:whatsapp_templates,id'],
            'broadcast_list_ids'      => ['required', 'array', 'min:1'],
            'broadcast_list_ids.*'    => ['integer', 'exists:broadcast_lists,id'],
            'scheduled_at'            => ['nullable', 'date', 'after:now'],
            'business_id'             => ['nullable', 'integer'],
            'run_immediately'         => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'broadcast_list_ids.required' => 'Please select at least one Broadcast List for this campaign.',
            'broadcast_list_ids.min'      => 'Please select at least one Broadcast List for this campaign.',
        ];
    }
}
