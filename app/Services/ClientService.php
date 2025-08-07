<?php

namespace App\Services;

use App\Models\Client;
use Illuminate\Support\Facades\Auth;

class ClientService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function create(array $data): Client {
        $client = Client::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'is_active' => $data['is_active'] ?? true,
            'created_by' => Auth::id()
        ]);

        $this->activityLogService->log(
            'create',
            'client',
            $client->id,
            [
                'name' => $client->name,
                'description' => $client->description,
            ]
        );

        return $client;
    }

    public function delete(Client $client): bool {
        // Check if the client has any active servers
        if ($client->servers()->count() > 0) {
            throw new \Exception('Cannot delete a client with active servers.');
        }

        // Check if the client has any active users
        if ($client->users()->count() > 0) {
            throw new \Exception('Cannot delete a client with active users.');
        }

        $this->activityLogService->log(
            'delete',
            'client',
            $client->id,
            [
                'name' => $client->name,
            ]
        );

        return $client->delete();
    }

    public function toggleStatus(Client $client): Client {
        $client->update(['is_active' => !$client->is_active]);

        $this->activityLogService->log(
            'update',
            'client',
            $client->id,
            [
                'action' => 'status_toggle',
                'new_status' => $client->is_active ? 'active' : 'inactive'
            ]
        );

        return $client;
    }

    public function update(Client $client, array $data): Client {
        $oldData = [
            'name' => $client->name,
            'description' => $client->description,
            'is_active' => $client->is_active
        ];

        $client->update($data);

        $this->activityLogService->log(
            'update',
            'client',
            $client->id,
            [
                'old' => $oldData,
                'new' => [
                    'name' => $client->name,
                    'description' => $client->description,
                    'is_active' => $client->is_active
                ]
            ]
        );

        return $client;
    }
}
