<?php

namespace App\Http\Requests\AppType;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => [
                'sometimes', 
                'string', 
                'max:255', 
                Rule::unique('app_types')->ignore($this->route('app_type'))
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'This application type name already exists.',
        ];
    }
} 