<?php

namespace App\Modules\Contacts\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $contactId = $this->route('contact')?->id ?? $this->route('contact');

        return [
            'phone_number' => 'required|string|unique:contacts,phone_number,' . $contactId,
            'first_name'   => 'nullable|string|max:255',
            'last_name'    => 'nullable|string|max:255',
            'status'       => 'required|string|in:active,opted_out',
        ];
    }
}
