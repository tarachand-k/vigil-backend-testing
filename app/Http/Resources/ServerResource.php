<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'client_id' => $this->client_id,
            'client' => new ClientResource($this->whenLoaded('client')),
            'client_application_id' => $this->client_application_id,
            'client_application' => new ClientApplicationResource($this->whenLoaded('clientApplication')),
            'hostname' => $this->hostname,
            'ip_address' => $this->ip_address,
            'role' => $this->role->value,
            'role_label' => $this->role->label(),
            'app_type_id' => $this->app_type_id,
            'app_type' => new AppTypeResource($this->whenLoaded('appType')),
            'server_type_id' => $this->server_type_id,
            'server_type' => new ServerTypeResource($this->whenLoaded('serverType')),
            'comment' => $this->comment,
            'owner_name' => $this->owner_name,
            'owner_mobile' => $this->owner_mobile,
            'owner_email' => $this->owner_email,
            'is_paired' => $this->isPaired(),
            'ports' => ServerPortResource::collection($this->whenLoaded('ports')),
            'ports_count' => $this->whenCounted('ports'),
            'file_scans' => FileScanResource::collection($this->whenLoaded('fileScans')),
            'file_scans_count' => $this->whenCounted('fileScans'),
            'services' => ServiceResource::collection($this->whenLoaded('services')),
            'services_count' => $this->whenCounted('services'),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
