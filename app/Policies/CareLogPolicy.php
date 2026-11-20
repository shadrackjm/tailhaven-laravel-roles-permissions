<?php

namespace App\Policies;

use App\Models\CareLog;
use App\Models\User;

class CareLogPolicy
{
    // Anyone may delete a care log they wrote themselves.
    // Deleting someone else's needs the "care-logs.delete-any" permission.
    public function delete(User $user, CareLog $log): bool
    {
        return $log->user_id === $user->id || $user->can('care-logs.delete-any');
    }
}
