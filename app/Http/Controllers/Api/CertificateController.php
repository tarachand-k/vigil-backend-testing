<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Certificate\CreateCertificateRequest;
use App\Http\Requests\Certificate\UpdateCertificateRequest;
use App\Http\Resources\CertificateResource;
use App\Models\Certificate;
use App\Models\Client;
use App\Services\CertificateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CertificateController extends Controller
{
    protected array $relations = ['client', 'creator'];

    public function __construct(
        private readonly CertificateService $certificateService
    ) {}

    public function index(Request $request, Client $client): JsonResponse|ResourceCollection {
        $query = $client->certificates()->getQuery()
            ->with($this->getRelations());

        $result = $this->paginateOrGet($query->latest());

        return $this->respondWithResourceCollection(CertificateResource::collection($result));
    }

    public function store(CreateCertificateRequest $request, Client $client): JsonResponse {
        $certificate = $this->certificateService->create(
            $request->validated(),
            $client,
            $request->user()
        );
        $certificate->load($this->getRelations());

        return $this->respondCreated(new CertificateResource($certificate), 'Certificate created successfully.');
    }

    public function show(Client $client, Certificate $certificate): JsonResponse {
        // Check if certificate belongs to the client
        if ($certificate->client_id !== $client->id) {
            return $this->respondError('Certificate does not belong to this client', null, 404);
        }

        $certificate->load($this->getRelations());
        return $this->respondWithResource(new CertificateResource($certificate));
    }

    public function update(UpdateCertificateRequest $request, Client $client, Certificate $certificate): JsonResponse {
        // Check if certificate belongs to the client
        if ($certificate->client_id !== $client->id) {
            return $this->respondError('Certificate does not belong to this client', null, 404);
        }

        $certificate = $this->certificateService->update($certificate, $request->validated());
        $certificate->load($this->getRelations());

        return $this->respondUpdated(new CertificateResource($certificate), 'Certificate updated successfully.');
    }

    public function destroy(Client $client, Certificate $certificate): JsonResponse {
        // Check if certificate belongs to the client
        if ($certificate->client_id !== $client->id) {
            return $this->respondError('Certificate does not belong to this client', null, 404);
        }

        $this->certificateService->delete($certificate);

        return $this->respondSuccess('Certificate deleted successfully.');
    }
}
