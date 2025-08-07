<?php

namespace App\Http\Requests\User;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateUserRequest extends FormRequest
{
    public function authorize(): bool {
        return $this->user()->isAdmin();
    }

    public function rules(): array {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'client_id' => ['required', 'exists:clients,id'],
            'is_active' => ['boolean']
        ];
    }

    public function messages(): array {
        return [
            'role.required' => 'The user role is required.',
            'role.enum' => 'The selected role is invalid.',
            'client_id.required' => 'The client is required.',
            'client_id.exists' => 'The selected client does not exist.'
        ];
    }
}
