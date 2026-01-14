<?php

namespace App\Observers;

use App\Models\Monitor;
use App\Services\DashboardService;

class MonitorObserver
{
    public function __construct(
        private DashboardService $dashboardService
    ) {}

    public function created(Monitor $monitor): void
    {
        $this->dashboardService->invalidateCache($monitor->organization_id);
    }

    public function updated(Monitor $monitor): void
    {
        $this->dashboardService->invalidateCache($monitor->organization_id);
    }

    public function deleted(Monitor $monitor): void
    {
        $this->dashboardService->invalidateCache($monitor->organization_id);
    }
}
