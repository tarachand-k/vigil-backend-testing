<?php

namespace App\Http\Requests\License;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLicenseRequest extends FormRequest
{
    public function authorize(): bool {
        return $this->user()->isAdmin();
    }

    public function rules(): array {
        return [
            // 'client_id' => ['sometimes', 'exists:clients,id'],
            'license_key' => [
                'sometimes',
                'string',
                Rule::unique('licenses', 'license_key')->ignore($this->route('license'))
            ],
            'start_date' => ['sometimes', 'date', 'before_or_equal:end_date'],
            'end_date' => ['sometimes', 'date', 'after_or_equal:start_date'],
            'is_valid' => ['boolean'],
        ];
    }

    public function messages(): array {
        return [
            // 'client_id.exists' => 'The selected client does not exist.',
            'license_key.unique' => 'A license with this license key already exists.',
            'start_date.before_or_equal' => 'Start date must be before or equal to end date.',
            'end_date.after_or_equal' => 'End date must be after or equal to start date.',
        ];
    }
}
