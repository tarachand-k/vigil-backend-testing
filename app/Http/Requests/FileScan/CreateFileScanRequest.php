<?php

namespace App\Http\Requests\FileScan;

use Illuminate\Foundation\Http\FormRequest;

class CreateFileScanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'path' => ['required', 'string'],
            'is_excluded' => ['boolean'],
            'is_critical' => ['boolean'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'path.required' => 'The file path is required.',
        ];
    }
} 