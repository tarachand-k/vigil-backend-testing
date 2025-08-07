<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Client;
use App\Models\User;

class CertificateService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function create(array $data, Client $client, User $creator): Certificate {
        $certificate = $client->certificates()->create([
            ...$data,
            'created_by' => $creator->id,
        ]);

        $this->activityLogService->log(
            'create',
            'certificate',
            $certificate->id,
            [
                'client' => $client->name,
                'certificate_expiry_date' => $certificate->expiry_date,
                'message' => "Created certificate for client: {$client->name}"
            ]
        );

        return $certificate;
    }

    public function update(Certificate $certificate, array $data): Certificate {
        $oldData = $certificate->toArray();
        $certificate->update($data);

        $this->activityLogService->log(
            'update',
            'certificate',
            $certificate->id,
            [
                'client' => $certificate->client->name,
                'message' => "Updated certificate for client: {$certificate->client->name}",
                'old' => $oldData,
                'new' => $certificate->toArray()
            ]
        );

        return $certificate;
    }

    public function delete(Certificate $certificate): bool {
        $clientName = $certificate->client->name;
        $deleted = $certificate->delete();

        if ($deleted) {
            $this->activityLogService->log(
                'delete',
                'certificate',
                $certificate->id,
                [
                    'client' => $clientName,
                    'message' => "Deleted certificate for client: {$clientName}"
                ]
            );
        }

        return $deleted;
    }
}
