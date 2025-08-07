<?php

namespace App\Services;

use App\Models\ServerType;
use App\Models\User;

class ServerTypeService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function create(array $data, User $creator): ServerType {
        $serverType = ServerType::create([
            ...$data,
            'created_by' => $creator->id,
        ]);

        $this->activityLogService->log(
            'create',
            'server_type',
            $serverType->id,
            [
                'name' => $serverType->name,
                'message' => "Created server type: {$serverType->name}"
            ]
        );

        return $serverType;
    }

    public function delete(ServerType $serverType): bool {
        // Check if the server type is in use
        if ($serverType->servers()->exists()) {
            throw new \Exception('Cannot delete server type that is in use by servers.');
        }

        $name = $serverType->name;
        $deleted = $serverType->delete();

        if ($deleted) {
            $this->activityLogService->log(
                'delete',
                'server_type',
                $serverType->id,
                [
                    'name' => $name,
                    'message' => "Deleted server type: {$name}"
                ]
            );
        }

        return $deleted;
    }

    public function toggleStatus(ServerType $serverType): ServerType {
        $serverType->update(['is_active' => !$serverType->is_active]);

        $this->activityLogService->log(
            'update',
            'server_type',
            $serverType->id,
            [
                'name' => $serverType->name,
                'action' => 'status_toggle',
                'status' => $serverType->is_active ? 'active' : 'inactive',
                'message' => "Updated server type status: {$serverType->name}"
            ]
        );

        return $serverType;
    }

    public function update(ServerType $serverType, array $data): ServerType {
        $oldData = $serverType->toArray();
        $serverType->update($data);

        $this->activityLogService->log(
            'update',
            'server_type',
            $serverType->id,
            [
                'name' => $serverType->name,
                'message' => "Updated server type: {$serverType->name}",
                'old' => $oldData,
                'new' => $serverType->toArray()
            ]
        );

        return $serverType;
    }
}
