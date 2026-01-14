<?php

namespace App\Policies;

use App\Models\Incident;
use App\Models\User;

class IncidentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Incident $incident): bool
    {
        return $user->organization_id === $incident->monitor->organization_id;
    }

    public function update(User $user, Incident $incident): bool
    {
        return $user->organization_id === $incident->monitor->organization_id;
    }
}
