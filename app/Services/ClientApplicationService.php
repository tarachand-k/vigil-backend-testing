<?php

namespace App\Services;

use App\Models\ClientApplication;

class ClientApplicationService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    )
    {
    }

    public function create(array $data): ClientApplication
    {
        $clientApplication = ClientApplication::create([
            'client_id' => $data['client_id'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);

        $this->activityLogService->log(
            'create',
            'client_application',
            $clientApplication->id,
            [
                'name' => $clientApplication->name,
                'description' => $clientApplication->description,
            ]
        );

        return $clientApplication;
    }

    public function delete(ClientApplication $clientApplication): bool
    {
        // Check if the client has any active servers
        if ($clientApplication->servers()->count() > 0) {
            throw new \Exception('Cannot delete a client application with active servers.');
        }

        $this->activityLogService->log(
            'delete',
            'client_application',
            $clientApplication->id,
            [
                'name' => $clientApplication->name,
            ]
        );

        return $clientApplication->delete();
    }

    public function toggleStatus(ClientApplication $clientApplication): ClientApplication
    {
        $clientApplication->update(['is_active' => !$clientApplication->is_active]);

        $this->activityLogService->log(
            'update',
            'client_application',
            $clientApplication->id,
            [
                'action' => 'status_toggle',
                'new_status' => $clientApplication->is_active ? 'active' : 'inactive'
            ]
        );

        return $clientApplication;
    }

    public function update(ClientApplication $clientApplication, array $data): ClientApplication
    {
        $oldData = [
            'name' => $clientApplication->name,
            'description' => $clientApplication->description,
            'is_active' => $clientApplication->is_active
        ];

        $clientApplication->update($data);

        $this->activityLogService->log(
            'update',
            'client_application',
            $clientApplication->id,
            [
                'old' => $oldData,
                'new' => [
                    'name' => $clientApplication->name,
                    'description' => $clientApplication->description,
                    'is_active' => $clientApplication->is_active
                ]
            ]
        );

        return $clientApplication;
    }
}
