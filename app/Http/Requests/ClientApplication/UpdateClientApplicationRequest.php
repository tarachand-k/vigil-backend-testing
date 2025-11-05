<?php

namespace App\Http\Requests\ClientApplication;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientApplicationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'client_id' => ['sometimes', 'exists:clients,id'],
            'name' => ['sometimes', 'string'],
            'description' => ['sometimes', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
