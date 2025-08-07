<?php

namespace App\Services;

use App\Models\AppType;
use App\Models\User;

class AppTypeService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function create(array $data, User $creator): AppType {
        $appType = AppType::create([
            ...$data,
            'created_by' => $creator->id,
        ]);

        $this->activityLogService->log(
            'create',
            'app_type',
            $appType->id,
            [
                'name' => $appType->name,
                'message' => "Created application type: {$appType->name}"
            ]
        );

        return $appType;
    }

    public function delete(AppType $appType): bool {
        // Check if the app type is in use
        if ($appType->servers()->exists()) {
            throw new \Exception('Cannot delete application type that is in use by servers.');
        }

        $name = $appType->name;
        $deleted = $appType->delete();

        if ($deleted) {
            $this->activityLogService->log(
                'delete',
                'app_type',
                $appType->id,
                [
                    'name' => $name,
                    'message' => "Deleted application type: {$name}"
                ]
            );
        }

        return $deleted;
    }

    public function toggleStatus(AppType $appType): AppType {
        $appType->update(['is_active' => !$appType->is_active]);

        $this->activityLogService->log(
            'update',
            'app_type',
            $appType->id,
            [
                'name' => $appType->name,
                'action' => 'status_toggle',
                'status' => $appType->is_active ? 'active' : 'inactive',
                'message' => "Updated application type status: {$appType->name}"
            ]
        );

        return $appType;
    }

    public function update(AppType $appType, array $data): AppType {
        $oldData = $appType->toArray();
        $appType->update($data);

        $this->activityLogService->log(
            'update',
            'app_type',
            $appType->id,
            [
                'name' => $appType->name,
                'message' => "Updated application type: {$appType->name}",
                'old' => $oldData,
                'new' => $appType->toArray()
            ]
        );

        return $appType;
    }
}
