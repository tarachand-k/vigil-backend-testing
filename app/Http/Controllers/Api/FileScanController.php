<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FileScan\CreateFileScanRequest;
use App\Http\Requests\FileScan\UpdateFileScanRequest;
use App\Http\Resources\FileScanResource;
use App\Models\FileScan;
use App\Models\Server;
use App\Services\FileScanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class FileScanController extends Controller
{
    protected array $relations = ['server', 'creator'];

    public function __construct(
        private readonly FileScanService $fileScanService
    ) {}

    public function index(Request $request, Server $server): JsonResponse|ResourceCollection {
        $query = $server->fileScans()->withTrashed()
            ->with($this->getRelations())
            ->when($request->path, function ($query, $path) {
                $query->where('path', 'like', "%{$path}%");
            })
            ->when($request->has('is_excluded'), function ($query) use ($request) {
                $query->where('is_excluded', $request->boolean('is_excluded'));
            })
            ->when($request->has('is_critical'), function ($query) use ($request) {
                $query->where('is_critical', $request->boolean('is_critical'));
            });

        $result = $this->paginateOrGet($query->latest("id"));

        return $this->respondWithResourceCollection(FileScanResource::collection($result));
    }

    public function store(CreateFileScanRequest $request, Server $server): JsonResponse {
        $fileScan = $this->fileScanService->create(
            $request->validated(),
            $server,
            $request->user()
        );
        $fileScan->load($this->getRelations());

        return $this->respondCreated(new FileScanResource($fileScan), 'File scan configuration created successfully.');
    }

    public function show(Server $server, FileScan $fileScan): JsonResponse {
        if ($fileScan->server_id !== $server->id) {
            return $this->respondError('File scan does not belong to this server', null, 404);
        }

        $fileScan->load($this->getRelations());

        return $this->respondWithResource(new FileScanResource($fileScan));
    }

    public function update(UpdateFileScanRequest $request, Server $server, FileScan $fileScan): JsonResponse {
        if ($fileScan->server_id !== $server->id) {
            return $this->respondError('File scan does not belong to this server', null, 404);
        }

        $fileScan = $this->fileScanService->update($fileScan, $request->validated());
        $fileScan->load($this->getRelations());

        return $this->respondUpdated(new FileScanResource($fileScan), 'File scan configuration updated successfully.');
    }

    public function destroy(Server $server, FileScan $fileScan): JsonResponse {
        if ($fileScan->server_id !== $server->id) {
            return $this->respondError('File scan does not belong to this server', null, 404);
        }

        $this->fileScanService->delete($fileScan);

        return $this->respondSuccess('File scan configuration deleted successfully.');
    }
}
