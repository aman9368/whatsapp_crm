<?php

namespace App\Modules\Campaign\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates campaign update input.
 * Only DRAFT and SCHEDULED campaigns can be updated.
 * Contact resolution is deferred to run-time, same as create.
 */
class UpdateCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'                 => ['sometimes', 'string', 'max:255'],
            'description'          => ['nullable', 'string'],
            'template_id'          => ['sometimes', 'integer', 'exists:whatsapp_templates,id'],
            'broadcast_list_ids'   => ['sometimes', 'array', 'min:1'],
            'broadcast_list_ids.*' => ['integer', 'exists:broadcast_lists,id'],
            'scheduled_at'         => ['nullable', 'date'],
        ];
    }
}
