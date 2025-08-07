<?php

namespace App\Http\Requests\User;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool {
        return $this->user()->isAdmin();
    }

    public function rules(): array {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'email',
                'max:255',
                Rule::unique('users')->ignore($this->route('user'))
            ],
            'role' => ['sometimes', Rule::enum(UserRole::class)],
            'client_id' => ['sometimes', 'exists:clients,id'],
            'is_active' => ['sometimes', 'boolean']
        ];
    }

    public function messages(): array {
        return [
            'role.enum' => 'The selected role is invalid.',
            'client_id.exists' => 'The selected client does not exist.'
        ];
    }
}
