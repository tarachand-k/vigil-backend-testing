<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\License\CreateLicenseRequest;
use App\Http\Requests\License\UpdateLicenseRequest;
use App\Http\Resources\LicenseResource;
use App\Models\Client;
use App\Models\License;
use App\Services\LicenseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class LicenseController extends Controller
{
    protected array $relations = ['client', 'creator'];

    public function __construct(
        private readonly LicenseService $licenseService
    ) {}

    public function index(Request $request, Client $client): JsonResponse|ResourceCollection {
        $query = $client->licenses()->getQuery()
            ->with($this->getRelations())
            ->when($request->search, function ($query, $search) {
                $query->where('license_key', 'like', "%{$search}%");
            })
            ->when($request->has('is_valid'), function ($query) use ($request) {
                $query->where('is_valid', $request->boolean('is_valid'));
            });

        $result = $this->paginateOrGet($query->latest());

        return $this->respondWithResourceCollection(LicenseResource::collection($result));
    }

    public function store(CreateLicenseRequest $request, Client $client): JsonResponse {
        $license = $this->licenseService->create(
            $request->validated(),
            $client,
            $request->user()
        );
        $license->load($this->getRelations());

        return $this->respondCreated(new LicenseResource($license), 'License created successfully.');
    }

    public function show(Client $client, License $license): JsonResponse {
        // Check if license belongs to the client
        if ($license->client_id !== $client->id) {
            return $this->respondError('License does not belong to this client', null, 404);
        }

        $license->load($this->getRelations());
        return $this->respondWithResource(new LicenseResource($license));
    }

    public function update(UpdateLicenseRequest $request, Client $client, License $license): JsonResponse {
        // Check if license belongs to the client
        if ($license->client_id !== $client->id) {
            return $this->respondError('License does not belong to this client', null, 404);
        }

        $license = $this->licenseService->update($license, $request->validated());
        $license->load($this->getRelations());

        return $this->respondUpdated(new LicenseResource($license), 'License updated successfully.');
    }

    public function destroy(Client $client, License $license): JsonResponse {
        // Check if license belongs to the client
        if ($license->client_id !== $client->id) {
            return $this->respondError('License does not belong to this client', null, 404);
        }

        $this->licenseService->delete($license);

        return $this->respondSuccess('License deleted successfully.');
    }

    public function validate(Request $request): JsonResponse {
        $request->validate([
            'license_key' => ['required', 'string']
        ]);

        $isValid = $this->licenseService->validateLicense($request->license_key);

        return $this->respondSuccess(null, ['is_valid' => $isValid]);
    }
}
