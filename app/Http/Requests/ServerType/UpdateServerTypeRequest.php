<?php

namespace App\Http\Requests\ServerType;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServerTypeRequest extends FormRequest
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
                Rule::unique('server_types')->ignore($this->route('server_type'))
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'This server type name already exists.',
        ];
    }
} 