<?php

namespace App\Http\Resources;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Certificate */
class CertificateResource extends JsonResource
{
    public function toArray(Request $request): array {
        return [
            'id' => $this->id,
            'client' => new ClientResource($this->whenLoaded('client')),
            'client_id' => $this->client_id,
            'certificate_path' => $this->certificate_path,
            'expiry_date' => $this->expiry_date->format('Y-m-d'),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
