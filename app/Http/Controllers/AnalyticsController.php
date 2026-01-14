<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Monitor;
use App\Models\MonitorCheck;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $organizationId = $user->organization_id;
        $period = $request->get('period', '7d');

        // Calculate date range based on period
        $endDate = Carbon::now();
        $startDate = match ($period) {
            '24h' => Carbon::now()->subDay(),
            '7d' => Carbon::now()->subDays(7),
            '30d' => Carbon::now()->subDays(30),
            '90d' => Carbon::now()->subDays(90),
            default => Carbon::now()->subDays(7),
        };

        // Get all monitors for the organization
        $monitors = Monitor::where('organization_id', $organizationId)->get();

        // Overall stats
        $totalMonitors = $monitors->count();
        $avgUptime = $monitors->avg('uptime_24h') ?? 100;
        $avgResponseTime = $monitors->avg('last_response_time_ms') ?? 0;

        // Get monitor checks for the period
        $monitorIds = $monitors->pluck('id');

        // Response time trend data
        $responseTimeTrend = MonitorCheck::whereIn('monitor_id', $monitorIds)
            ->where('checked_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(checked_at) as date'),
                DB::raw('AVG(response_time_ms) as avg_response_time'),
                DB::raw('MIN(response_time_ms) as min_response_time'),
                DB::raw('MAX(response_time_ms) as max_response_time')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Uptime trend data
        $uptimeTrend = MonitorCheck::whereIn('monitor_id', $monitorIds)
            ->where('checked_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(checked_at) as date'),
                DB::raw('SUM(CASE WHEN status = "up" THEN 1 ELSE 0 END) as up_count'),
                DB::raw('COUNT(*) as total_count')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                $item->uptime_percentage = $item->total_count > 0
                    ? round(($item->up_count / $item->total_count) * 100, 2)
                    : 100;
                return $item;
            });

        // Incidents count by severity/status
        $incidentStats = Incident::whereHas('monitor', function ($query) use ($organizationId) {
            $query->where('organization_id', $organizationId);
        })
            ->where('started_at', '>=', $startDate)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $totalIncidents = array_sum($incidentStats);
        $resolvedIncidents = $incidentStats['resolved'] ?? 0;
        $activeIncidents = $totalIncidents - $resolvedIncidents;

        // Mean time to resolution
        $mttr = Incident::whereHas('monitor', function ($query) use ($organizationId) {
            $query->where('organization_id', $organizationId);
        })
            ->where('started_at', '>=', $startDate)
            ->where('status', 'resolved')
            ->whereNotNull('resolved_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, started_at, resolved_at)) as mttr')
            ->value('mttr') ?? 0;

        // Top monitors by response time
        $slowestMonitors = Monitor::where('organization_id', $organizationId)
            ->whereNotNull('last_response_time_ms')
            ->orderByDesc('last_response_time_ms')
            ->take(5)
            ->get();

        // Monitors with most incidents
        $monitorsWithMostIncidents = Monitor::where('organization_id', $organizationId)
            ->withCount(['incidents' => function ($query) use ($startDate) {
                $query->where('started_at', '>=', $startDate);
            }])
            ->orderByDesc('incidents_count')
            ->take(5)
            ->get();

        // Status distribution
        $statusDistribution = [
            'up' => $monitors->where('status', 'up')->count(),
            'down' => $monitors->where('status', 'down')->count(),
            'paused' => $monitors->where('status', 'paused')->count(),
            'pending' => $monitors->where('status', 'pending')->count(),
        ];

        // Checks performed count
        $checksPerformed = MonitorCheck::whereIn('monitor_id', $monitorIds)
            ->where('checked_at', '>=', $startDate)
            ->count();

        return view('analytics.index', compact(
            'period',
            'totalMonitors',
            'avgUptime',
            'avgResponseTime',
            'responseTimeTrend',
            'uptimeTrend',
            'totalIncidents',
            'activeIncidents',
            'resolvedIncidents',
            'mttr',
            'slowestMonitors',
            'monitorsWithMostIncidents',
            'statusDistribution',
            'checksPerformed'
        ));
    }

    public function export(Request $request)
    {
        $user = Auth::user();
        $organizationId = $user->organization_id;
        $period = $request->get('period', '7d');
        $format = $request->get('format', 'csv');

        $endDate = Carbon::now();
        $startDate = match ($period) {
            '24h' => Carbon::now()->subDay(),
            '7d' => Carbon::now()->subDays(7),
            '30d' => Carbon::now()->subDays(30),
            '90d' => Carbon::now()->subDays(90),
            default => Carbon::now()->subDays(7),
        };

        $monitors = Monitor::where('organization_id', $organizationId)->get();
        $monitorIds = $monitors->pluck('id');

        $data = MonitorCheck::whereIn('monitor_id', $monitorIds)
            ->where('checked_at', '>=', $startDate)
            ->with('monitor:id,name,url')
            ->orderBy('checked_at', 'desc')
            ->get()
            ->map(function ($check) {
                return [
                    'monitor' => $check->monitor->name ?? 'Unknown',
                    'url' => $check->monitor->url ?? '',
                    'status' => $check->status,
                    'response_time_ms' => $check->response_time_ms,
                    'status_code' => $check->status_code,
                    'checked_at' => $check->checked_at->toISOString(),
                ];
            });

        if ($format === 'csv') {
            $filename = 'paypulse-analytics-' . $period . '-' . now()->format('Y-m-d') . '.csv';

            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];

            $callback = function () use ($data) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Monitor', 'URL', 'Status', 'Response Time (ms)', 'Status Code', 'Checked At']);

                foreach ($data as $row) {
                    fputcsv($file, $row);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        // JSON format
        return response()->json($data);
    }
}
