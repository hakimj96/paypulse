<?php

namespace App\Policies;

use App\Models\MaintenanceWindow;
use App\Models\User;

class MaintenanceWindowPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, MaintenanceWindow $maintenanceWindow): bool
    {
        return $user->organization_id === $maintenanceWindow->organization_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, MaintenanceWindow $maintenanceWindow): bool
    {
        return $user->organization_id === $maintenanceWindow->organization_id;
    }

    public function delete(User $user, MaintenanceWindow $maintenanceWindow): bool
    {
        return $user->organization_id === $maintenanceWindow->organization_id;
    }
}
