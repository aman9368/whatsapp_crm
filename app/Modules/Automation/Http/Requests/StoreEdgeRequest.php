<?php

namespace App\Modules\Automation\Http\Requests;

use App\Modules\Automation\Enums\EdgeType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreEdgeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'source_node_id' => ['required', 'integer', 'exists:automation_nodes,id'],
            'target_node_id' => ['required', 'integer', 'exists:automation_nodes,id', 'different:source_node_id'],
            'condition_type' => ['required', 'string', new Enum(EdgeType::class)],
            'condition_value' => ['nullable', 'array'],
        ];
    }
}
