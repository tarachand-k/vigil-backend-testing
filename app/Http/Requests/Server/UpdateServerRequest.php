<?php

namespace App\Http\Requests\Server;

use App\Enums\ServerRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UpdateServerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'client_id' => ['sometimes', 'exists:clients,id'],
            'client_application_id' => ['sometimes', 'exists:client_applications,id'],
            'hostname' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('servers')->where(function ($query) {
                    return $query->where('client_id', $this->input('client_id') ?? $this->route('server')->client_id);
                })->ignore($this->route('server')),
            ],
            'ip_address' => ['sometimes', 'ip'],
            'role' => ['sometimes', new Enum(ServerRole::class)],
            'app_type_id' => ['sometimes', 'exists:app_types,id'],
            'server_type_id' => ['sometimes', 'exists:server_types,id'],
            'comment' => ['nullable', 'string'],
            'owner_name' => ['sometimes', 'string', 'max:255'],
            'owner_mobile' => ['sometimes', 'string', 'max:20'],
            'owner_email' => ['sometimes', 'email'],
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.exists' => 'The selected client does not exist.',
            'client_application_id.exists' => 'The selected application does not exist.',
            'hostname.unique' => 'This hostname already exists for the selected client.',
            'ip_address.ip' => 'Please enter a valid IP address.',
            'app_type_id.exists' => 'The selected application type does not exist.',
            'server_type_id.exists' => 'The selected server type does not exist.',
            'owner_email.email' => 'Please enter a valid email address.',
        ];
    }
}
