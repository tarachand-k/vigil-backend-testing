<?php

namespace App\Services;

use App\Models\FileScan;
use App\Models\Server;
use App\Models\User;

class FileScanService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function create(array $data, Server $server, User $creator): FileScan {
        $fileScan = $server->fileScans()->create([
            ...$data,
            'created_by' => $creator->id,
        ]);

        $type = $fileScan->is_excluded ? 'exclusion' : 'inclusion';
        $criticality = $fileScan->is_critical ? ' (critical)' : '';

        $this->activityLogService->log(
            'create',
            'file_scan',
            $fileScan->id,
            [
                'path' => $fileScan->path,
                'server' => $server->hostname,
                'is_excluded' => $fileScan->is_excluded,
                'is_critical' => $fileScan->is_critical,
                'message' => "Created file scan {$type}{$criticality} for path: {$fileScan->path} on server: {$server->hostname}"
            ]
        );

        return $fileScan;
    }

    public function update(FileScan $fileScan, array $data): FileScan {
        $oldData = $fileScan->toArray();
        $fileScan->update($data);

        $type = $fileScan->is_excluded ? 'exclusion' : 'inclusion';
        $criticality = $fileScan->is_critical ? ' (critical)' : '';

        $this->activityLogService->log(
            'update',
            'file_scan',
            $fileScan->id,
            [
                'path' => $fileScan->path,
                'server' => $fileScan->server->hostname,
                'is_excluded' => $fileScan->is_excluded,
                'is_critical' => $fileScan->is_critical,
                'message' => "Updated file scan {$type}{$criticality} for path: {$fileScan->path} on server: {$fileScan->server->hostname}",
                'old' => $oldData,
                'new' => $fileScan->toArray()
            ]
        );

        return $fileScan;
    }

    public function delete(FileScan $fileScan): bool {
        $path = $fileScan->path;
        $serverHostname = $fileScan->server->hostname;

        $deleted = $fileScan->delete();

        if ($deleted) {
            $this->activityLogService->log(
                'delete',
                'file_scan',
                $fileScan->id,
                [
                    'path' => $path,
                    'server' => $serverHostname,
                    'message' => "Deleted file scan for path: {$path} from server: {$serverHostname}"
                ]
            );
        }

        return $deleted;
    }
}
