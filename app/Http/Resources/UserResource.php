<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array {
        return [
            'id' => $this->id,
            'client_id' => $this->client_id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'is_active' => $this->is_active,
            'password_change_required' => $this->password_change_required,
            'client' => new ClientResource($this->whenLoaded('client')),
            'last_login_at' => $this->last_login_at?->format('Y-m-d H:i:s'),
            'password_changed_at' => $this->password_changed_at?->format('Y-m-d H:i:s'),
            'password_expires_at' => $this->password_expires_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'deleted_at' => $this->deleted_at,
        ];
    }
}
