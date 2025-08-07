<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServerType\CreateServerTypeRequest;
use App\Http\Requests\ServerType\UpdateServerTypeRequest;
use App\Http\Resources\ServerTypeResource;
use App\Models\ServerType;
use App\Services\ServerTypeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ServerTypeController extends Controller
{
    protected array $relations = ['creator'];

    public function __construct(
        private readonly ServerTypeService $serverTypeService
    ) {}

    public function index(Request $request): JsonResponse|ResourceCollection {
        $query = ServerType::query()
            ->with($this->getRelations())
            // ->withCount('servers')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($request->has('is_active'), function ($query) use ($request) {
                $query->where('is_active', $request->boolean('is_active'));
            });

        $result = $query->latest("id")->get();

        return $this->respondWithResourceCollection(ServerTypeResource::collection($result));
    }

    public function store(CreateServerTypeRequest $request): JsonResponse {
        $serverType = $this->serverTypeService->create($request->validated(), $request->user());
        $serverType->load($this->getRelations());

        return $this->respondCreated(new ServerTypeResource($serverType), 'Server type created successfully.');
    }

    public function show(ServerType $serverType): JsonResponse {
        $serverType->load($this->getRelations());
        $serverType->loadCount('servers');

        return $this->respondWithResource(new ServerTypeResource($serverType));
    }

    public function update(UpdateServerTypeRequest $request, ServerType $serverType): JsonResponse {
        $serverType = $this->serverTypeService->update($serverType, $request->validated());
        $serverType->load($this->getRelations());

        return $this->respondUpdated(new ServerTypeResource($serverType), 'Server type updated successfully.');
    }

    public function destroy(ServerType $serverType): JsonResponse {
        try {
            $this->serverTypeService->delete($serverType);
            return $this->respondSuccess('Server type deleted successfully.');
        } catch (\Exception $e) {
            return $this->respondError($e->getMessage(), $e, 422);
        }
    }

    public function toggleStatus(ServerType $serverType): JsonResponse {
        $serverType = $this->serverTypeService->toggleStatus($serverType);
        $serverType->load($this->getRelations());

        return $this->respondUpdated(new ServerTypeResource($serverType), 'Server type status updated successfully.');
    }
}
