<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Server\CreateServerRequest;
use App\Http\Requests\Server\UpdateServerRequest;
use App\Http\Resources\ServerResource;
use App\Models\Server;
use App\Services\ServerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ServerController extends Controller
{
    protected array $relations = ['client', 'appType', 'serverType', 'creator', 'ports', 'fileScans', 'services', 'clientApplication'];

    public function __construct(
        private readonly ServerService $serverService
    )
    {
    }

    public function index(Request $request): JsonResponse|ResourceCollection
    {
        $query = Server::withTrashed()
            ->with($this->getRelations())
            ->withCount(['ports', 'fileScans', 'services'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('hostname', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%")
                        ->orWhere('owner_name', 'like', "%{$search}%")
                        ->orWhere('owner_email', 'like', "%{$search}%");
                });
            })
            ->when($request->client_id, function ($query, $clientId) {
                $query->where('client_id', $clientId);
            })
            ->when($request->role, function ($query, $role) {
                $query->where('role', $role);
            })
            ->when($request->app_type_id, function ($query, $appTypeId) {
                $query->where('app_type_id', $appTypeId);
            })
            ->when($request->server_type_id, function ($query, $serverTypeId) {
                $query->where('server_type_id', $serverTypeId);
            })
            ->when($request->has('is_paired'), function ($query) use ($request) {
                if ($request->boolean('is_paired')) {
                    $query->whereHas('dcPair')->orWhereHas('drPair');
                } else {
                    $query->whereDoesntHave('dcPair')->whereDoesntHave('drPair');
                }
            });

        $user = $request->user();

        if ($user->role->value !== 'super_admin') {
            $query->where("client_id", $user->client_id);
        }

        $result = $query->latest("id")->get();

        return $this->respondWithResourceCollection(ServerResource::collection($result));
    }

    public function store(CreateServerRequest $request): JsonResponse
    {
        $server = $this->serverService->create($request->validated(), $request->user());
        $server->load($this->getRelations());

        return $this->respondCreated(new ServerResource($server), 'Server created successfully.');
    }

    public function show(Server $server): JsonResponse
    {
        $server->load($this->getRelations());
        $server->loadCount(['ports', 'fileScans', 'services']);

        return $this->respondWithResource(new ServerResource($server));
    }

    public function update(UpdateServerRequest $request, Server $server): JsonResponse
    {
        $server = $this->serverService->update($server, $request->validated());
        $server->load($this->getRelations());

        return $this->respondUpdated(new ServerResource($server), 'Server updated successfully.');
    }

    public function destroy(Server $server): JsonResponse
    {
        try {
            $this->serverService->delete($server);
            return $this->respondSuccess('Server deleted successfully.');
        } catch (\Exception $e) {
            return $this->respondError($e->getMessage(), $e, 422);
        }
    }

    public function getPairableServers(Request $request): JsonResponse
    {
        $request->validate([
            'client_id' => ['required', 'exists:clients,id']
        ]);

        $pairableServers = $this->serverService->getPairableServers($request->client_id);

        return $this->respondSuccess(null, [
            'dc_servers' => ServerResource::collection($pairableServers['dc_servers']),
            'dr_servers' => ServerResource::collection($pairableServers['dr_servers'])
        ]);
    }
}
