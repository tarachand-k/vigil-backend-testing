<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class CreateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:clients,name'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean']
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'A client with this name already exists.',
        ];
    }
} 