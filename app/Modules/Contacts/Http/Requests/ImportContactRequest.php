<?php

namespace App\Modules\Contacts\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'csv_file' => [
                'required',
                'file',
                'extensions:csv,txt,xlsx,xls',
                'max:10240', // 10 MB
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'csv_file.required'   => 'Please select a file to import.',
            'csv_file.file'       => 'The uploaded file is invalid.',
            'csv_file.uploaded'   => 'The csv file failed to upload. Please check server upload limits (upload_max_filesize) or file size.',
            'csv_file.extensions' => 'Only CSV, TXT, XLSX, and XLS files are allowed.',
            'csv_file.mimes'      => 'Only CSV, TXT, XLSX, and XLS files are allowed.',
            'csv_file.max'        => 'The file size must not exceed 10 MB.',
        ];
    }
}
