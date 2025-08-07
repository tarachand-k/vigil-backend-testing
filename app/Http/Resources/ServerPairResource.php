<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServerPairResource extends JsonResource
{
    public function toArray(Request $request): array {
        return [
            'id' => $this->id,
            'client_id' => $this->client_id,
            'client' => new ClientResource($this->whenLoaded('client')),
            'dc_server_id' => $this->dc_server_id,
            'dc_server' => new ServerResource($this->whenLoaded('dcServer')),
            'dr_server_id' => $this->dr_server_id,
            'dr_server' => new ServerResource($this->whenLoaded('drServer')),
            'ports_diff_enabled' => $this->ports_diff_enabled,
            'filescan_diff_enabled' => $this->filescan_diff_enabled,
            'services_diff_enabled' => $this->services_diff_enabled,
            'creator' => new UserResource($this->whenLoaded('creator')),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'deleted_at' => $this->deleted_at,
        ];
    }
}
