<?php

namespace App\Http\Requests\Service;

use App\Enums\ServiceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class CreateServiceRequest extends FormRequest
{
    public function authorize(): bool {
        return $this->user()->isAdmin();
    }

    public function rules(): array {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', new Enum(ServiceType::class)],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages(): array {
        return [
            'name.required' => 'The service name is required.',
            'type.required' => 'The service type is required.',
        ];
    }
}
