<?php

namespace App\Services;

use App\Models\Server;
use App\Models\ServerPort;
use App\Models\User;

class ServerPortService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function create(array $data, Server $server, User $creator): ServerPort {
        $serverPort = $server->ports()->create([
            ...$data,
            'created_by' => $creator->id,
        ]);

        $this->activityLogService->log(
            'create',
            'server_port',
            $serverPort->id,
            [
                'port_number' => $serverPort->port_number,
                'port_type' => $serverPort->port_type->value,
                'server' => $server->hostname,
                'message' => "Created port {$serverPort->port_number} ({$serverPort->port_type->value}) for server: {$server->hostname}"
            ]
        );

        return $serverPort;
    }

    public function update(ServerPort $serverPort, array $data): ServerPort {
        $oldData = $serverPort->toArray();
        $serverPort->update($data);

        $this->activityLogService->log(
            'update',
            'server_port',
            $serverPort->id,
            [
                'port_number' => $serverPort->port_number,
                'port_type' => $serverPort->port_type->value,
                'server' => $serverPort->server->hostname,
                'message' => "Updated port {$serverPort->port_number} ({$serverPort->port_type->value}) for server: {$serverPort->server->hostname}",
                'old' => $oldData,
                'new' => $serverPort->toArray()
            ]
        );

        return $serverPort;
    }

    public function delete(ServerPort $serverPort): bool {
        $portNumber = $serverPort->port_number;
        $portType = $serverPort->port_type->value;
        $serverHostname = $serverPort->server->hostname;

        $deleted = $serverPort->delete();

        if ($deleted) {
            $this->activityLogService->log(
                'delete',
                'server_port',
                $serverPort->id,
                [
                    'port_number' => $portNumber,
                    'port_type' => $portType,
                    'server' => $serverHostname,
                    'message' => "Deleted port {$portNumber} ({$portType}) from server: {$serverHostname}"
                ]
            );
        }

        return $deleted;
    }
}
