<?php

namespace App\Http\Requests\License;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateLicenseRequest extends FormRequest
{
    public function authorize(): bool {
        return $this->user()->isAdmin();
    }

    public function rules(): array {
        return [
            // 'client_id' => ['required', 'exists:clients,id'], // No longer needed from request body
            'license_key' => ['required', Rule::unique('licenses', 'license_key')],
            'start_date' => ['required', 'date', 'before_or_equal:end_date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_valid' => ['boolean'],
        ];
    }

    public function messages(): array {
        return [
            // 'client_id.required' => 'Please select a client.', // No longer needed
            // 'client_id.exists' => 'The selected client does not exist.', // No longer needed
            'license_key.required' => 'License key is required',
            'license_key.unique' => 'A license with this license key already exists.',
            'start_date.required' => 'Please specify the license start date.',
            'start_date.before_or_equal' => 'Start date must be before or equal to end date.',
            'end_date.required' => 'Please specify the license end date.',
            'end_date.after_or_equal' => 'End date must be after or equal to start date.',
        ];
    }
}
