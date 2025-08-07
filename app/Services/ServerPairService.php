<?php

namespace App\Services;

use App\Models\ServerPair;
use App\Models\User;

class ServerPairService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function create(array $data, User $creator): ServerPair {
        $serverPair = ServerPair::create([
            ...$data,
            'created_by' => $creator->id,
        ]);

        $this->activityLogService->log(
            'create',
            'server_pair',
            $serverPair->id,
            [
                'dc_server' => $serverPair->dcServer->hostname,
                'dr_server' => $serverPair->drServer->hostname,
                'message' => "Created server pair between DC: {$serverPair->dcServer->hostname} and DR: {$serverPair->drServer->hostname}"
            ]
        );

        return $serverPair;
    }

    public function update(ServerPair $serverPair, array $data): ServerPair {
        $oldData = $serverPair->toArray();
        $serverPair->update($data);

        $this->activityLogService->log(
            'update',
            'server_pair',
            $serverPair->id,
            [
                'dc_server' => $serverPair->dcServer->hostname,
                'dr_server' => $serverPair->drServer->hostname,
                'message' => "Updated server pair between DC: {$serverPair->dcServer->hostname} and DR: {$serverPair->drServer->hostname}",
                'old' => $oldData,
                'new' => $serverPair->toArray()
            ]
        );

        return $serverPair;
    }

    public function delete(ServerPair $serverPair): bool {
        $dcHostname = $serverPair->dcServer->hostname;
        $drHostname = $serverPair->drServer->hostname;

        $deleted = $serverPair->delete();

        if ($deleted) {
            $this->activityLogService->log(
                'delete',
                'server_pair',
                $serverPair->id,
                [
                    'dc_server' => $dcHostname,
                    'dr_server' => $drHostname,
                    'message' => "Deleted server pair between DC: {$dcHostname} and DR: {$drHostname}"
                ]
            );
        }

        return $deleted;
    }
}
