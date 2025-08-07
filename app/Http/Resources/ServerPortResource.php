<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServerPortResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'server_id' => $this->server_id,
            'port_number' => $this->port_number,
            'port_type' => $this->port_type->value,
            'port_type_label' => $this->port_type->label(),
            'description' => $this->description,
            'server' => new ServerResource($this->whenLoaded('server')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'deleted_at' => $this->deleted_at,
        ];
    }
} 