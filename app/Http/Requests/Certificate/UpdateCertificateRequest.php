<?php

namespace App\Http\Requests\Certificate;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCertificateRequest extends FormRequest
{
    public function authorize(): bool {
        return $this->user()->isAdmin();
    }

    public function rules(): array {
        return [
            'client_id' => ['sometimes', 'exists:clients,id'],
            'certificate_path' => ['sometimes', 'string'],
            'expiry_date' => ['sometimes', 'date'],
        ];
    }

    public function messages(): array {
        return [
            'client_id.exists' => 'The selected client does not exist.',
        ];
    }
}
