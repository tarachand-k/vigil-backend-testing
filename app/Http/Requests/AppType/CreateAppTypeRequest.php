<?php

namespace App\Http\Requests\AppType;

use Illuminate\Foundation\Http\FormRequest;

class CreateAppTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:app_types,name'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Application type name is required.',
            'name.unique' => 'This application type name already exists.',
        ];
    }
} 