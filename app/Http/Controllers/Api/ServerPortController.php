<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServerPort\CreateServerPortRequest;
use App\Http\Requests\ServerPort\UpdateServerPortRequest;
use App\Http\Resources\ServerPortResource;
use App\Models\Server;
use App\Models\ServerPort;
use App\Services\ServerPortService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ServerPortController extends Controller
{
    protected array $relations = ['server', 'creator'];

    public function __construct(
        private readonly ServerPortService $serverPortService
    ) {}

    public function index(Request $request, Server $server): JsonResponse|ResourceCollection {
        $query = $server->ports()->withTrashed()
            ->with($this->getRelations())
            ->when($request->port_number, function ($query, $portNumber) {
                $query->where('port_number', $portNumber);
            })
            ->when($request->port_type, function ($query, $portType) {
                $query->where('port_type', $portType);
            });

        $result = $this->paginateOrGet($query->latest("id"));

        return $this->respondWithResourceCollection(ServerPortResource::collection($result));
    }

    public function store(CreateServerPortRequest $request, Server $server): JsonResponse {
        $serverPort = $this->serverPortService->create(
            $request->validated(),
            $server,
            $request->user()
        );
        $serverPort->load($this->getRelations());

        return $this->respondCreated(new ServerPortResource($serverPort), 'Server port created successfully.');
    }

    public function show(Server $server, ServerPort $port): JsonResponse {
        if ($port->server_id !== $server->id) {
            return $this->respondError('Port does not belong to this server', null, 404);
        }

        $port->load($this->getRelations());

        return $this->respondWithResource(new ServerPortResource($port));
    }

    public function update(UpdateServerPortRequest $request, Server $server, ServerPort $port): JsonResponse {
        if ($port->server_id !== $server->id) {
            return $this->respondError('Port does not belong to this server', null, 404);
        }

        $port = $this->serverPortService->update($port, $request->validated());
        $port->load($this->getRelations());

        return $this->respondUpdated(new ServerPortResource($port), 'Server port updated successfully.');
    }

    public function destroy(Server $server, ServerPort $port): JsonResponse {
        if ($port->server_id !== $server->id) {
            return $this->respondError('Port does not belong to this server', null, 404);
        }

        $this->serverPortService->delete($port);

        return $this->respondSuccess('Server port deleted successfully.');
    }
}
