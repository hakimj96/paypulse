<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private DashboardService $dashboardService
    ) {}

    public function index(Request $request): View
    {
        $organizationId = Auth::user()->organization_id;

        // Get cached dashboard statistics
        $stats = $this->dashboardService->getStats($organizationId);

        // Get cached active incidents
        $activeIncidents = $this->dashboardService->getActiveIncidents($organizationId);

        // Get cached recent monitors
        $recentMonitors = $this->dashboardService->getRecentMonitors($organizationId);

        return view('dashboard', [
            'totalMonitors' => $stats['totalMonitors'],
            'upMonitors' => $stats['upMonitors'],
            'downMonitors' => $stats['downMonitors'],
            'degradedMonitors' => $stats['degradedMonitors'],
            'overallUptime' => $stats['overallUptime'],
            'avgResponseTime' => $stats['avgResponseTime'],
            'activeIncidents' => $activeIncidents,
            'recentMonitors' => $recentMonitors,
        ]);
    }
}
