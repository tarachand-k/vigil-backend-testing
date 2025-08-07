<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AppType\CreateAppTypeRequest;
use App\Http\Requests\AppType\UpdateAppTypeRequest;
use App\Http\Resources\AppTypeResource;
use App\Models\AppType;
use App\Services\AppTypeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class AppTypeController extends Controller
{
    protected array $relations = ['creator'];

    public function __construct(
        private readonly AppTypeService $appTypeService
    ) {}

    public function index(Request $request): JsonResponse|ResourceCollection {
        $query = AppType::query()
            ->with($this->getRelations())
            ->withCount('servers')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($request->has('is_active'), function ($query) use ($request) {
                $query->where('is_active', $request->boolean('is_active'));
            });

        $result = $query->latest("id")->get();

        return $this->respondWithResourceCollection(AppTypeResource::collection($result));
    }

    public function store(CreateAppTypeRequest $request): JsonResponse {
        $appType = $this->appTypeService->create($request->validated(), $request->user());
        $appType->load($this->getRelations());

        return $this->respondCreated(new AppTypeResource($appType), 'Application type created successfully.');
    }

    public function show(AppType $appType): JsonResponse {
        $appType->load($this->getRelations());
        $appType->loadCount('servers');

        return $this->respondWithResource(new AppTypeResource($appType));
    }

    public function update(UpdateAppTypeRequest $request, AppType $appType): JsonResponse {
        $appType = $this->appTypeService->update($appType, $request->validated());
        $appType->load($this->getRelations());

        return $this->respondUpdated(new AppTypeResource($appType), 'Application type updated successfully.');
    }

    public function destroy(AppType $appType): JsonResponse {
        try {
            $this->appTypeService->delete($appType);
            return $this->respondSuccess('Application type deleted successfully.');
        } catch (\Exception $e) {
            return $this->respondError($e->getMessage(), $e, 422);
        }
    }

    public function toggleStatus(AppType $appType): JsonResponse {
        $appType = $this->appTypeService->toggleStatus($appType);
        $appType->load($this->getRelations());

        return $this->respondUpdated(new AppTypeResource($appType), 'Application type status updated successfully.');
    }
}
