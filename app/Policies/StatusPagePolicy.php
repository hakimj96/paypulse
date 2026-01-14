<?php

namespace App\Policies;

use App\Models\StatusPage;
use App\Models\User;

class StatusPagePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, StatusPage $statusPage): bool
    {
        return $user->organization_id === $statusPage->organization_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, StatusPage $statusPage): bool
    {
        return $user->organization_id === $statusPage->organization_id;
    }

    public function delete(User $user, StatusPage $statusPage): bool
    {
        return $user->organization_id === $statusPage->organization_id;
    }
}
