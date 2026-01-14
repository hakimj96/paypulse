<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Models\Monitor;
use App\Models\MonitorCheck;
use App\Models\Organization;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // System-wide statistics
        $stats = [
            'total_organizations' => Organization::count(),
            'total_users' => User::count(),
            'total_monitors' => Monitor::count(),
            'active_monitors' => Monitor::where('is_active', true)->where('is_paused', false)->count(),
            'total_incidents' => Incident::count(),
            'active_incidents' => Incident::where('status', '!=', 'resolved')->count(),
            'checks_today' => MonitorCheck::whereDate('checked_at', today())->count(),
            'checks_this_month' => MonitorCheck::whereMonth('checked_at', now()->month)->count(),
        ];

        // Organizations by plan
        $organizationsByPlan = Organization::select('plan_id', DB::raw('count(*) as count'))
            ->groupBy('plan_id')
            ->with('plan')
            ->get()
            ->map(fn($org) => [
                'plan' => $org->plan?->name ?? 'No Plan',
                'count' => $org->count,
            ]);

        // Recent organizations
        $recentOrganizations = Organization::with(['plan', 'users'])
            ->withCount(['monitors', 'users'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Monitor status distribution
        $monitorStatus = [
            'up' => Monitor::where('last_status', 'up')->count(),
            'down' => Monitor::where('last_status', 'down')->count(),
            'degraded' => Monitor::where('last_status', 'degraded')->count(),
            'unknown' => Monitor::where('last_status', 'unknown')->count(),
        ];

        // Recent incidents across all organizations
        $recentIncidents = Incident::with(['monitor.organization'])
            ->orderBy('started_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'organizationsByPlan',
            'recentOrganizations',
            'monitorStatus',
            'recentIncidents'
        ));
    }
}
