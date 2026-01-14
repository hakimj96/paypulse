<?php

namespace App\Policies;

use App\Models\AlertChannel;
use App\Models\User;

class AlertChannelPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, AlertChannel $alertChannel): bool
    {
        return $user->organization_id === $alertChannel->organization_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, AlertChannel $alertChannel): bool
    {
        return $user->organization_id === $alertChannel->organization_id;
    }

    public function delete(User $user, AlertChannel $alertChannel): bool
    {
        return $user->organization_id === $alertChannel->organization_id;
    }
}
