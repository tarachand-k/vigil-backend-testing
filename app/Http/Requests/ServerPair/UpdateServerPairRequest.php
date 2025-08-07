<?php

namespace App\Http\Requests\ServerPair;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServerPairRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        // Only allow updating diff settings, not the server relationships
        return [
            'ports_diff_enabled' => ['boolean'],
            'filescan_diff_enabled' => ['boolean'],
            'services_diff_enabled' => ['boolean'],
        ];
    }
} 