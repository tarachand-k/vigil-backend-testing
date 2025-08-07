<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SystemSetting\UpdateSystemSettingRequest;
use App\Http\Resources\SystemSettingResource;
use App\Models\SystemSetting;
use App\Services\SystemSettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class SystemSettingController extends Controller
{
    protected array $relations = ['creator'];

    public function __construct(
        private readonly SystemSettingService $systemSettingService
    ) {}

    /**
     * Get all system settings
     */
    public function index(Request $request): JsonResponse|ResourceCollection {
        $query = SystemSetting::query()
            ->with($this->getRelations())
            ->when($request->key, function ($query, $key) {
                $query->where('key', 'like', "%{$key}%");
            });

        $result = $query->latest("id")->get();

        return $this->respondWithResourceCollection(SystemSettingResource::collection($result));
    }

    /**
     * Get a specific system setting by key
     */
    public function show(SystemSetting $systemSetting): JsonResponse {
        $systemSetting->load($this->getRelations());

        return $this->respondWithResource(new SystemSettingResource($systemSetting));
    }

    /**
     * Update a system setting
     */
    public function update(UpdateSystemSettingRequest $request, SystemSetting $systemSetting): JsonResponse {
        $systemSetting = $this->systemSettingService->update($systemSetting, $request->validated(), $request->user());

        return $this->respondUpdated(new SystemSettingResource($systemSetting), 'System setting updated successfully.');
    }

    /**
     * Get password policy settings
     */
    public function getPasswordPolicy(): JsonResponse {
        $passwordSettings = $this->systemSettingService->getPasswordPolicySettings();

        return $this->respondSuccess(null, ['password_policy' => $passwordSettings]);
    }

    /**
     * Update password policy settings
     */
    public function updatePasswordPolicy(Request $request): JsonResponse {
        $request->validate([
            'password_expiry_days' => 'required|integer|min:1|max:365',
            'password_history_count' => 'required|integer|min:1|max:10',
            'min_password_length' => 'required|integer|min:6|max:30',
            'require_uppercase' => 'required|boolean',
            'require_lowercase' => 'required|boolean',
            'require_number' => 'required|boolean',
            'require_special_char' => 'required|boolean'
        ]);

        $this->systemSettingService->updatePasswordPolicy($request->all(), $request->user());

        return $this->respondSuccess(
            'Password policy updated successfully.',
            ['password_policy' => $this->systemSettingService->getPasswordPolicySettings()]
        );
    }
}
