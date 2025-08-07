<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\CreateUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class UserController extends Controller
{
    protected array $relations = ['client'];

    public function __construct(
        private readonly UserService $userService
    ) {}

    public function index(Request $request): JsonResponse|ResourceCollection {
        $query = User::withTrashed()
            ->with($this->getRelations())
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->client_id, function ($query, $clientId) {
                $query->where('client_id', $clientId);
            })
            ->when($request->role, function ($query, $role) {
                $query->where('role', $role);
            })
            ->when($request->has('is_active'), function ($query) use ($request) {
                $query->where('is_active', $request->boolean('is_active'));
            });
            
        $user = $request->user();
                
        if ($user->role->value !== 'super_admin') {
            $query->where("client_id", $user->client_id);
        }

        $result = $this->paginateOrGet($query->latest("id"));

        return $this->respondWithResourceCollection(UserResource::collection($result));
    }

    public function store(CreateUserRequest $request): JsonResponse {
        $user = $this->userService->create($request->validated());
        $user->load($this->getRelations());

        return $this->respondCreated(new UserResource($user), 'User created successfully.');
    }

    public function show(User $user): JsonResponse {
        $user->load($this->getRelations());
        return $this->respondWithResource(new UserResource($user));
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse {
        $user = $this->userService->update($user, $request->validated());
        $user->load($this->getRelations());

        return $this->respondUpdated(new UserResource($user), 'User updated successfully.');
    }

    public function destroy(User $user): JsonResponse {
        $this->userService->delete($user);

        return $this->respondSuccess('User deleted successfully.');
    }

    public function toggleStatus(User $user): JsonResponse {
        $user = $this->userService->toggleStatus($user);
        $user->load($this->getRelations());

        return $this->respondUpdated(new UserResource($user), 'User status updated successfully.');
    }

    /**
     * Reset a user's password
     */
    public function resetPassword(User $user): JsonResponse {
        $this->userService->resetPassword($user);

        return $this->respondSuccess('Password reset email sent successfully.');
    }
}
