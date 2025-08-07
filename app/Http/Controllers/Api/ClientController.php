<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\CreateClientRequest;
use App\Http\Requests\Client\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use App\Services\ClientService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ClientController extends Controller
{
    protected array $relations = ['creator', 'users', 'licenses', 'servers'];

    public function __construct(
        private readonly ClientService $clientService
    ) {}

    public function index(Request $request): JsonResponse|ResourceCollection {
        $query = Client::withTrashed()
            ->with($this->getRelations())
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->has('is_active'), function ($query) use ($request) {
                $query->where('is_active', $request->boolean('is_active'));
            });
            
        $user = $request->user();
                
        if ($user->role->value !== 'super_admin') {
            $query->where("id", $user->client_id);
        }

        $result = $this->paginateOrGet($query->latest("id"));

        return $this->respondWithResourceCollection(ClientResource::collection($result));
    }

    public function store(CreateClientRequest $request): JsonResponse {
        $client = $this->clientService->create($request->validated());
        $client->load($this->getRelations());

        return $this->respondCreated(new ClientResource($client));
    }

    public function show(Client $client): JsonResponse {
        $client->load($this->getRelations());
        return $this->respondWithResource(new ClientResource($client));
    }

    public function update(UpdateClientRequest $request, Client $client): JsonResponse {
        $client = $this->clientService->update($client, $request->validated());
        $client->load($this->getRelations());

        return $this->respondUpdated(new ClientResource($client));
    }

    public function destroy(Client $client): JsonResponse {
        try {
            $this->clientService->delete($client);
            return $this->respondSuccess('Client deleted successfully.');
        } catch (\Exception $e) {
            return $this->respondError($e->getMessage(), $e, 422);
        }
    }

    public function toggleStatus(Client $client): JsonResponse {
        $client = $this->clientService->toggleStatus($client);
        $client->load($this->getRelations());

        return $this->respondUpdated(new ClientResource($client), 'Client status updated successfully.');
    }
}
