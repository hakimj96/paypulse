<?php

namespace App\Policies;

use App\Models\ScheduledReport;
use App\Models\User;

class ScheduledReportPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ScheduledReport $report): bool
    {
        return $user->organization_id === $report->organization_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, ScheduledReport $report): bool
    {
        return $user->organization_id === $report->organization_id;
    }

    public function delete(User $user, ScheduledReport $report): bool
    {
        return $user->organization_id === $report->organization_id;
    }
}
