<?php

namespace App\Http\Requests\ServerPair;

use App\Enums\ServerRole;
use App\Models\Server;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateServerPairRequest extends FormRequest
{
    public function authorize(): bool {
        return $this->user()->isAdmin();
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator) {
        $validator->after(function ($validator) {
            // Validate DC server role and client
            if ($this->filled('dc_server_id') && $this->filled('client_id')) {
                $dcServer = Server::find($this->dc_server_id);
                if ($dcServer && ($dcServer->role->value !== 'DC' || $dcServer->client_id != $this->client_id)) {
                    $validator->errors()->add('dc_server_id', 'The selected DC server must have DC role and belong to the selected client.');
                }
            }
            
            // Validate DR server role and client
            if ($this->filled('dr_server_id') && $this->filled('client_id')) {
                $drServer = Server::find($this->dr_server_id);
                if ($drServer && ($drServer->role->value !== 'DR' || $drServer->client_id != $this->client_id)) {
                    $validator->errors()->add('dr_server_id', 'The selected DR server must have DR role and belong to the selected client.');
                }
            }
        });
    }

    public function rules(): array {
        return [
            'client_id' => ['required', 'exists:clients,id'],
            'dc_server_id' => [
                'required',
                'exists:servers,id',
                Rule::unique('server_pairs', 'dc_server_id')->whereNull('deleted_at'),
            ],
            'dr_server_id' => [
                'required',
                'exists:servers,id',
                'different:dc_server_id',
                Rule::unique('server_pairs', 'dr_server_id')->whereNull('deleted_at'),
            ],
            'ports_diff_enabled' => ['boolean'],
            'filescan_diff_enabled' => ['boolean'],
            'services_diff_enabled' => ['boolean'],
        ];
    }

    public function messages(): array {
        return [
            'client_id.required' => 'The client is required.',
            'client_id.exists' => 'The selected client does not exist.',
            'dc_server_id.required' => 'The DC server is required.',
            'dc_server_id.exists' => 'The selected DC server does not exist.',
            'dc_server_id.unique' => 'The selected DC server is already paired.',
            'dr_server_id.required' => 'The DR server is required.',
            'dr_server_id.exists' => 'The selected DR server does not exist.',
            'dr_server_id.different' => 'The DC and DR servers must be different.',
            'dr_server_id.unique' => 'The selected DR server is already paired.',
        ];
    }
}
