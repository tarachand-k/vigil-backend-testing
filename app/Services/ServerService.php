<?php

namespace App\Services;

use App\Enums\ServerRole;
use App\Models\Server;
use App\Models\User;

class ServerService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function create(array $data, User $creator): Server {
        $server = Server::create([
            ...$data,
            'created_by' => $creator->id,
        ]);

        $this->activityLogService->log(
            'create',
            'server',
            $server->id,
            [
                'hostname' => $server->hostname,
                'message' => "Created server: {$server->hostname}"
            ]
        );

        return $server;
    }

    public function update(Server $server, array $data): Server {
        $oldData = $server->toArray();
        $server->update($data);

        $this->activityLogService->log(
            'update',
            'server',
            $server->id,
            [
                'hostname' => $server->hostname,
                'message' => "Updated server: {$server->hostname}",
                'old' => $oldData,
                'new' => $server->toArray()
            ]
        );

        return $server;
    }

    public function delete(Server $server): bool {
        // Check if the server is paired and prevent deletion
        if ($server->isPaired() && $server->pair) {
            throw new \Exception('Cannot delete a server that is part of a pair. Please delete the pair first.');
        }

        $hostname = $server->hostname;
        $deleted = $server->delete();

        if ($deleted) {
            $this->activityLogService->log(
                'delete',
                'server',
                $server->id,
                [
                    'hostname' => $hostname,
                    'message' => "Deleted server: {$hostname}"
                ]
            );
        }

        return $deleted;
    }

    public function getPairableServers(int $clientId): array {
        $dcServers = Server::where('client_id', $clientId)
            ->where('role', ServerRole::DC)
            ->whereDoesntHave('dcPair')
            ->get();

        $drServers = Server::where('client_id', $clientId)
            ->where('role', ServerRole::DR)
            ->whereDoesntHave('drPair')
            ->get();

        return [
            'dc_servers' => $dcServers,
            'dr_servers' => $drServers
        ];
    }
}
