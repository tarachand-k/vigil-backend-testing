<?php

namespace App\Http\Requests\ServerType;

use Illuminate\Foundation\Http\FormRequest;

class CreateServerTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:server_types,name'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Server type name is required.',
            'name.unique' => 'This server type name already exists.',
        ];
    }
} 