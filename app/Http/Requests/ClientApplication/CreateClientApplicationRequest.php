<?php

namespace App\Http\Requests\ClientApplication;

use Illuminate\Foundation\Http\FormRequest;

class CreateClientApplicationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'client_id' => ['required', 'exists:clients,id'],
            'name' => ['required', 'string'],
            'description' => ['required', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
