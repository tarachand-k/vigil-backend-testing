<?php

namespace App\Services;

use App\Models\Client;
use App\Models\License;
use App\Models\User;
use Illuminate\Support\Str;

class LicenseService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function create(array $data, Client $client, User $creator): License {
        $license = $client->licenses()->create([
            ...$data,
            'created_by' => $creator->id,
        ]);

        $this->activityLogService->log(
            'create',
            'license',
            $license->id,
            [
                'client' => $client->name,
                'license_key' => $license->license_key,
                'message' => "Created license for client: {$client->name}"
            ]
        );

        return $license;
    }

    public function update(License $license, array $data): License {
        $oldData = $license->toArray();
        $license->update($data);

        $this->activityLogService->log(
            'update',
            'license',
            $license->id,
            [
                'client' => $license->client->name,
                'message' => "Updated license for client: {$license->client->name}",
                'old' => $oldData,
                'new' => $license->toArray()
            ]
        );

        return $license;
    }

    public function delete(License $license): bool {
        $clientName = $license->client->name;
        $deleted = $license->delete();

        if ($deleted) {
            $this->activityLogService->log(
                'delete',
                'license',
                $license->id,
                [
                    'client' => $clientName,
                    'message' => "Deleted license for client: {$clientName}"
                ]
            );
        }

        return $deleted;
    }

    public function validateLicense(string $licenseKey): bool {
        $license = License::where('license_key', $licenseKey)
            ->where('is_valid', true)
            ->first();

        if (!$license) {
            return false;
        }

        return now()->between($license->start_date, $license->end_date);
    }

    protected function generateLicenseKey(): string {
        do {
            $key = strtoupper(Str::random(16));
        } while (License::where('license_key', $key)->exists());

        return $key;
    }
}
