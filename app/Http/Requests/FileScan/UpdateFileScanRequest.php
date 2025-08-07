<?php

namespace App\Http\Requests\FileScan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFileScanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'path' => ['sometimes', 'string'],
            'is_excluded' => ['boolean'],
            'is_critical' => ['boolean'],
            'description' => ['nullable', 'string'],
        ];
    }
} 