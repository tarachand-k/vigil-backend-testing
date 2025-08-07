<?php

namespace App\Http\Requests\ServerPort;

use App\Enums\PortType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class CreateServerPortRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'port_number' => [
                'required', 
                'integer', 
                'between:1,65535',
            ],
            'port_type' => ['required', new Enum(PortType::class)],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'port_number.required' => 'The port number is required.',
            'port_number.integer' => 'The port number must be an integer.',
            'port_number.between' => 'The port number must be between 1 and 65535.',
            'port_type.required' => 'The port type is required.',
        ];
    }
} 