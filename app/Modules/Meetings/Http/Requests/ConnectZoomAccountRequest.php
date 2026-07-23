<?php

namespace App\Modules\Meetings\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConnectZoomAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string'],
        ];
    }
}
