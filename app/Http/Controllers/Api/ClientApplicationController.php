<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\ClientApplication\CreateClientApplicationRequest;
use App\Http\Requests\ClientApplication\UpdateClientApplicationRequest;
use App\Http\Resources\ClientApplicationResource;
use App\Models\ClientApplication;
use App\Services\ClientApplicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClientApplicationController extends Controller
{
    protected array $relations = ['client'];

    public function __construct(
        private readonly ClientApplicationService $clientApplicationService
    )
    {
    }

    public function index(Request $request): JsonResponse
    {
        $query = ClientApplication::with($this->getRelations())
            ->filter();

        $user = $request->user();

        if ($user->role !== UserRole::SUPER_ADMIN) {
            $query->where('client_id', $user->client_id);
        }

        $result = $query->latest("id")->get();

        return $this->respondWithResourceCollection(ClientApplicationResource::collection($result));
    }

    public function store(CreateClientApplicationRequest $request): JsonResponse
    {
        $clientApplication = $this->clientApplicationService->create($request->validated());
        $clientApplication->load($this->getRelations());

        return $this->respondCreated(new ClientApplicationResource($clientApplication));
    }

    public function show(Request $request, ClientApplication $clientApplication): JsonResponse
    {
        $clientApplication->load($this->getRelations());
        return $this->respondWithResource(new ClientApplicationResource($clientApplication));
    }

    public function update(UpdateClientApplicationRequest $request, ClientApplication $clientApplication): JsonResponse
    {
        $updatedClientApplication = $this->clientApplicationService->update($clientApplication, $request->validated());
        $updatedClientApplication->load($this->getRelations());

        return $this->respondUpdated(new ClientApplicationResource($updatedClientApplication));
    }

    public function destroy(ClientApplication $clientApplication): JsonResponse
    {
        try {
            $this->clientApplicationService->delete($clientApplication);
            return $this->respondSuccess('ClientApplication deleted successfully.');
        } catch (\Exception $e) {
            return $this->respondError($e->getMessage(), $e, 422);
        }
    }

    public function toggleStatus(ClientApplication $clientApplication): JsonResponse
    {
        $updatedClientApplication = $this->clientApplicationService->toggleStatus($clientApplication);
        $updatedClientApplication->load($this->getRelations());

        return $this->respondUpdated(new ClientApplicationResource($updatedClientApplication), 'ClientApplication status updated successfully.');
    }
}
