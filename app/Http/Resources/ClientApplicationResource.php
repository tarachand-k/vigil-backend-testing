<?php

namespace App\Http\Resources;

use App\Models\ClientApplication;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ClientApplication */
class ClientApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'client_id' => $this->client_id,

            'client' => new ClientResource($this->whenLoaded('client')),
        ];
    }
}
