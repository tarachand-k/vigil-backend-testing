<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    /**
     * Log an activity
     *
     * Standard method signature
     */
    public function log(
        string|User $actionOrUser,
        string $entityType,
        string|int|Model|null $entityIdOrMessage = null,
        array|Model|null $details = null,
        ?array $oldData = null
    ): ActivityLog {
        // Handle both parameter formats
        if ($actionOrUser instanceof User) {
            // Format 1: log($user, 'entity_action', 'message', $entity, $oldData)
            $user = $actionOrUser;
            $action = $entityType; // In this format, second param is the action
            $message = is_string($entityIdOrMessage) ? $entityIdOrMessage : null;
            $entity = is_object($details) ? $details : null;
            $details = is_array($details) ? $details : [];

            // If old data was provided, add it to details
            if ($oldData) {
                $details['old_data'] = $oldData;
            }

            // If we have an entity object, extract the ID
            $entityId = $entity?->id;
            $entityType = $entity ? strtolower(class_basename($entity)) : null;

            // Add message to details if it exists
            if ($message) {
                $details['message'] = $message;
            }

            return ActivityLog::create([
                'user_id' => $user->id,
                'client_id' => $user->client_id,
                'action' => $action,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'details' => $details,
                'ip_address' => request()->ip(),
            ]);
        } else {
            // Format 2: log('action', 'entity_type', $entityIdOrModel, $details)
            // Example call from AuthController: log('login', 'user', $user->id)

            $actionName = $actionOrUser;
            $passedEntityType = $entityType;
            $entitySubject = $entityIdOrMessage; // This is $user->id in the login case
            $detailsArray = $details ?? [];

            $currentlyAuthenticatedUser = Auth::user(); // This can be null during the login request itself

            $userIdToLog = null;
            $clientIdToLog = null;

            $entityIdForDb = null;
            $entityTypeForDb = $passedEntityType; // Default to passed entity type

            if ($entitySubject instanceof Model) {
                $entityModelInstance = $entitySubject;
                $entityIdForDb = $entityModelInstance->id;
                // If a model instance is passed as the subject, its class name is a more reliable entity_type
                $entityTypeForDb = strtolower(class_basename($entityModelInstance));
            } else {
                $entityIdForDb = $entitySubject; // Assumed to be an ID (e.g., $user->id from AuthController)
            }

            if ($currentlyAuthenticatedUser) {
                $userIdToLog = $currentlyAuthenticatedUser->id;
                $clientIdToLog = $currentlyAuthenticatedUser->client_id;
            } elseif ($actionName === 'login' && $entityTypeForDb === 'user' && $entityIdForDb) {
                // Special handling for the 'login' action if Auth::user() is null.
                // In this case, the user performing the action is the one being logged in,
                // and this user is also the primary entity of the log.
                $userModel = User::find($entityIdForDb);
                if ($userModel) {
                    $userIdToLog = $userModel->id;
                    $clientIdToLog = $userModel->client_id;
                }
                // If $userModel is null (e.g., an invalid ID was passed somehow),
                // $userIdToLog and $clientIdToLog will remain null.
                // This might indicate an issue upstream or a need for more robust error handling here.
            }
            // For other actions where Auth::user() is null and the above condition isn't met,
            // $userIdToLog might correctly remain null (e.g., system-level actions not tied to a specific user).

            return ActivityLog::create([
                'user_id' => $userIdToLog,
                'client_id' => $clientIdToLog,
                'action' => $actionName,
                'entity_type' => $entityTypeForDb,
                'entity_id' => $entityIdForDb,
                'details' => $detailsArray,
                'ip_address' => request()->ip(),
            ]);
        }
    }
}
