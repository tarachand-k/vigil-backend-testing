<?php

namespace App\Http\Requests\Server;

use App\Enums\ServerRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class CreateServerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'client_id' => ['required', 'exists:clients,id'],
            'client_application_id' => ['required', 'exists:client_applications,id'],
            'hostname' => [
                'required',
                'string',
                'max:255',
                'unique:servers,hostname,NULL,id,client_id,' . $this->client_id,
            ],
            'ip_address' => ['required', 'ip'],
            'role' => ['required', new Enum(ServerRole::class)],
            'app_type_id' => ['required', 'exists:app_types,id'],
            'server_type_id' => ['required', 'exists:server_types,id'],
            'comment' => ['nullable', 'string'],
            'owner_name' => ['required', 'string', 'max:255'],
            'owner_mobile' => ['required', 'string', 'max:20'],
            'owner_email' => ['required', 'email'],
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'The client is required.',
            'client_id.exists' => 'The selected client does not exist.',
            'client_application_id.required' => 'The client application is required.',
            'client_application_id.exists' => 'The client application does not exist.',
            'hostname.required' => 'The hostname is required.',
            'hostname.unique' => 'This hostname already exists for the selected client.',
            'ip_address.required' => 'The IP address is required.',
            'ip_address.ip' => 'Please enter a valid IP address.',
            'role.required' => 'The server role is required.',
            'app_type_id.required' => 'The application type is required.',
            'app_type_id.exists' => 'The selected application type does not exist.',
            'server_type_id.required' => 'The server type is required.',
            'server_type_id.exists' => 'The selected server type does not exist.',
            'owner_name.required' => 'The owner name is required.',
            'owner_mobile.required' => 'The owner mobile number is required.',
            'owner_email.required' => 'The owner email is required.',
            'owner_email.email' => 'Please enter a valid email address.',
        ];
    }
}
