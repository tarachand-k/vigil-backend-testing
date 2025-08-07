<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServerPair\CreateServerPairRequest;
use App\Http\Requests\ServerPair\UpdateServerPairRequest;
use App\Http\Resources\ServerPairResource;
use App\Models\ServerPair;
use App\Services\ServerPairService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ServerPairController extends Controller
{
    protected array $relations = ['client', 'dcServer', 'drServer', 'creator'];

    public function __construct(
        private readonly ServerPairService $serverPairService
    ) {}

    public function index(Request $request): JsonResponse|ResourceCollection {
        $query = ServerPair::withTrashed()
            ->with($this->getRelations())
            ->when($request->client_id, function ($query, $clientId) {
                $query->where('client_id', $clientId);
            })
            ->when($request->dc_server_id, function ($query, $dcServerId) {
                $query->where('dc_server_id', $dcServerId);
            })
            ->when($request->dr_server_id, function ($query, $drServerId) {
                $query->where('dr_server_id', $drServerId);
            });
            
        $user = $request->user();
                
        if ($user->role->value !== 'super_admin') {
            $query->where("client_id", $user->client_id);
        }

        $result = $this->paginateOrGet($query->latest("id"));

        return $this->respondWithResourceCollection(ServerPairResource::collection($result));
    }

    public function store(CreateServerPairRequest $request): JsonResponse {
        $serverPair = $this->serverPairService->create($request->validated(), $request->user());
        $serverPair->load($this->getRelations());

        return $this->respondCreated(new ServerPairResource($serverPair), 'Server pair created successfully.');
    }

    public function show(ServerPair $serverPair): JsonResponse {
        $serverPair->load($this->getRelations());

        return $this->respondWithResource(new ServerPairResource($serverPair));
    }

    public function update(UpdateServerPairRequest $request, ServerPair $serverPair): JsonResponse {
        $serverPair = $this->serverPairService->update($serverPair, $request->validated());
        $serverPair->load($this->getRelations());

        return $this->respondUpdated(new ServerPairResource($serverPair), 'Server pair updated successfully.');
    }

    public function destroy(ServerPair $serverPair): JsonResponse {
        $this->serverPairService->delete($serverPair);

        return $this->respondSuccess('Server pair deleted successfully.');
    }
}
