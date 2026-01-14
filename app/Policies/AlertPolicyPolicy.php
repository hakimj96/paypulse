<?php

namespace App\Policies;

use App\Models\AlertPolicy;
use App\Models\User;

class AlertPolicyPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, AlertPolicy $alertPolicy): bool
    {
        return $user->organization_id === $alertPolicy->organization_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, AlertPolicy $alertPolicy): bool
    {
        return $user->organization_id === $alertPolicy->organization_id;
    }

    public function delete(User $user, AlertPolicy $alertPolicy): bool
    {
        return $user->organization_id === $alertPolicy->organization_id;
    }
}
