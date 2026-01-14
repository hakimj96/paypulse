<?php

namespace App\Observers;

use App\Models\Incident;
use App\Services\DashboardService;

class IncidentObserver
{
    public function __construct(
        private DashboardService $dashboardService
    ) {}

    public function created(Incident $incident): void
    {
        $this->invalidateRelatedCache($incident);
    }

    public function updated(Incident $incident): void
    {
        $this->invalidateRelatedCache($incident);
    }

    public function deleted(Incident $incident): void
    {
        $this->invalidateRelatedCache($incident);
    }

    private function invalidateRelatedCache(Incident $incident): void
    {
        $organizationId = $incident->monitor?->organization_id;

        if ($organizationId) {
            $this->dashboardService->invalidateIncidentsCache($organizationId);
        }
    }
}
