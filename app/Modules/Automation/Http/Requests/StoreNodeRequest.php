<?php

namespace App\Modules\Automation\Http\Requests;

use App\Modules\Automation\Enums\NodeType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreNodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'string', new Enum(NodeType::class)],
            'label' => ['nullable', 'string', 'max:255'],
            'config' => ['nullable', 'array'],
            'pos_x' => ['nullable', 'integer'],
            'pos_y' => ['nullable', 'integer'],
        ];
    }
}
