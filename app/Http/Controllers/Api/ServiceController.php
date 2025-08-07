<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Service\CreateServiceRequest;
use App\Http\Requests\Service\UpdateServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Server;
use App\Models\Service;
use App\Services\ServiceManagementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ServiceController extends Controller
{
    protected array $relations = ['server', 'creator'];

    public function __construct(
        private readonly ServiceManagementService $serviceManagementService
    ) {}

    public function index(Request $request, Server $server): JsonResponse|ResourceCollection {
        $query = $server->services()->withTrashed()
            ->with($this->getRelations())
            ->when($request->name, function ($query, $serviceName) {
                $query->where('name', 'like', "%{$serviceName}%");
            })
            ->when($request->type, function ($query, $serviceType) {
                $query->where('type', $serviceType);
            });
        
        $result = $this->paginateOrGet($query->latest("id"));

        return $this->respondWithResourceCollection(ServiceResource::collection($result));
    }

    public function store(CreateServiceRequest $request, Server $server): JsonResponse {
        $service = $this->serviceManagementService->create(
            $request->validated(),
            $server,
            $request->user()
        );
        $service->load($this->getRelations());

        return $this->respondCreated(new ServiceResource($service), 'Service created successfully.');
    }

    public function show(Server $server, Service $service): JsonResponse {
        if ($service->server_id !== $server->id) {
            return $this->respondError('Service does not belong to this server', null, 404);
        }

        $service->load($this->getRelations());

        return $this->respondWithResource(new ServiceResource($service));
    }

    public function update(UpdateServiceRequest $request, Server $server, Service $service): JsonResponse {
        if ($service->server_id !== $server->id) {
            return $this->respondError('Service does not belong to this server', null, 404);
        }

        $service = $this->serviceManagementService->update($service, $request->validated());
        $service->load($this->getRelations());

        return $this->respondUpdated(new ServiceResource($service), 'Service updated successfully.');
    }

    public function destroy(Server $server, Service $service): JsonResponse {
        if ($service->server_id !== $server->id) {
            return $this->respondError('Service does not belong to this server', null, 404);
        }

        $this->serviceManagementService->delete($service);

        return $this->respondSuccess('Service deleted successfully.');
    }
}
