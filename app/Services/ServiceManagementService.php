<?php

namespace App\Services;

use App\Models\Server;
use App\Models\Service;
use App\Models\User;

class ServiceManagementService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function create(array $data, Server $server, User $creator): Service {
        $service = $server->services()->create([
            ...$data,
            'created_by' => $creator->id,
        ]);

        $this->activityLogService->log(
            'create',
            'service',
            $service->id,
            [
                'name' => $service->name,
                'type' => $service->type->value,
                'server' => $server->hostname,
                'message' => "Created service {$service->name} ({$service->type->value}) for server: {$server->hostname}"
            ]
        );

        return $service;
    }

    public function update(Service $service, array $data): Service {
        $oldData = $service->toArray();
        $service->update($data);

        $this->activityLogService->log(
            'update',
            'service',
            $service->id,
            [
                'name' => $service->name,
                'type' => $service->type->value,
                'server' => $service->server->hostname,
                'message' => "Updated service {$service->name} ({$service->type->value}) for server: {$service->server->hostname}",
                'old' => $oldData,
                'new' => $service->toArray()
            ]
        );

        return $service;
    }

    public function delete(Service $service): bool {
        $serviceName = $service->name;
        $serviceType = $service->type->value;
        $serverHostname = $service->server->hostname;

        $deleted = $service->delete();

        if ($deleted) {
            $this->activityLogService->log(
                'delete',
                'service',
                $service->id,
                [
                    'name' => $serviceName,
                    'type' => $serviceType,
                    'server' => $serverHostname,
                    'message' => "Deleted service {$serviceName} ({$serviceType}) from server: {$serverHostname}"
                ]
            );
        }

        return $deleted;
    }
}
