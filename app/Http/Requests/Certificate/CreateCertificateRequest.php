<?php

namespace App\Http\Requests\Certificate;

use Illuminate\Foundation\Http\FormRequest;

class CreateCertificateRequest extends FormRequest
{
    public function authorize(): bool {
        return $this->user()->isAdmin();
    }

    public function rules(): array {
        return [
            'certificate_path' => ['required', 'string'],
            'expiry_date' => ['required', 'date'],
        ];
    }

    public function messages(): array {
        return [
            'certificate_path.required' => 'Please specify the certificate path',
            'expiry_date.required.required' => 'Please specify the certificate expiry date.',
        ];
    }
}
