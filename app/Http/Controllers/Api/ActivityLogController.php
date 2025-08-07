<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityLogResource;
use App\Models\ActivityLog;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Http\Request;

class ActivityLogController extends Controller {
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request) {
        // $this->authorize('viewAny', ActivityLog::class);

        /** @var User $user */
        $user = $request->user();
        $query = ActivityLog::with(['user', 'client']);

        if ($user->role === UserRole::ADMIN) {
            $query->where('client_id', $user->client_id);
        } elseif ($user->role === UserRole::USER) {
            $query->where('user_id', $user->id);
        }
        // Super Admin sees all, so no additional user_id or client_id conditions.

        // Apply general filters from request (assuming ->filter() exists and handles request parameters)
        // and order by latest
        $activityLogs = $query->latest("id")->get();

        return $this->respondWithResourceCollection(ActivityLogResource::collection($activityLogs));
    }
}
