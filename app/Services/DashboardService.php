<?php

namespace App\Services;

use App\Models\Incident;
use App\Models\Monitor;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    private const CACHE_TTL_STATS = 60; // 1 minute for stats
    private const CACHE_TTL_INCIDENTS = 30; // 30 seconds for incidents
    private const CACHE_TTL_MONITORS = 30; // 30 seconds for recent monitors

    public function getStats(int $organizationId): array
    {
        $cacheKey = "dashboard:stats:{$organizationId}";

        return Cache::remember($cacheKey, self::CACHE_TTL_STATS, function () use ($organizationId) {
            $monitors = Monitor::where('organization_id', $organizationId)->get();

            return [
                'totalMonitors' => $monitors->count(),
                'upMonitors' => $monitors->where('last_status', 'up')->count(),
                'downMonitors' => $monitors->where('last_status', 'down')->count(),
                'degradedMonitors' => $monitors->where('last_status', 'degraded')->count(),
                'overallUptime' => $monitors->avg('uptime_24h') ?? 100,
                'avgResponseTime' => round($monitors->avg('last_response_time_ms') ?? 0, 2),
            ];
        });
    }

    public function getActiveIncidents(int $organizationId, int $limit = 5): \Illuminate\Database\Eloquent\Collection
    {
        $cacheKey = "dashboard:incidents:{$organizationId}:{$limit}";

        return Cache::remember($cacheKey, self::CACHE_TTL_INCIDENTS, function () use ($organizationId, $limit) {
            return Incident::whereHas('monitor', function ($query) use ($organizationId) {
                $query->where('organization_id', $organizationId);
            })
                ->where('status', '!=', 'resolved')
                ->with(['monitor'])
                ->orderBy('started_at', 'desc')
                ->take($limit)
                ->get();
        });
    }

    public function getRecentMonitors(int $organizationId, int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        $cacheKey = "dashboard:monitors:{$organizationId}:{$limit}";

        return Cache::remember($cacheKey, self::CACHE_TTL_MONITORS, function () use ($organizationId, $limit) {
            return Monitor::where('organization_id', $organizationId)
                ->orderBy('last_checked_at', 'desc')
                ->take($limit)
                ->get();
        });
    }

    public function invalidateCache(int $organizationId): void
    {
        Cache::forget("dashboard:stats:{$organizationId}");
        Cache::forget("dashboard:incidents:{$organizationId}:5");
        Cache::forget("dashboard:monitors:{$organizationId}:10");
    }

    public function invalidateStatsCache(int $organizationId): void
    {
        Cache::forget("dashboard:stats:{$organizationId}");
    }

    public function invalidateIncidentsCache(int $organizationId): void
    {
        Cache::forget("dashboard:incidents:{$organizationId}:5");
    }

    public function invalidateMonitorsCache(int $organizationId): void
    {
        Cache::forget("dashboard:monitors:{$organizationId}:10");
    }
}
