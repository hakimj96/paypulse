<?php

namespace App\Jobs;

use App\Models\DailyStatistic;
use App\Models\Monitor;
use App\Models\MonitorCheck;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class CalculateDailyStats implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 300;

    public function __construct(
        public Monitor $monitor,
        public string $date,
        public string $region = 'all'
    ) {
        $this->onQueue('stats');
    }

    public function handle(): void
    {
        $query = MonitorCheck::where('monitor_id', $this->monitor->id)
            ->whereDate('checked_at', $this->date);

        if ($this->region !== 'all') {
            $query->where('region', $this->region);
        }

        $stats = $query->selectRaw("
            COUNT(*) as total_checks,
            SUM(CASE WHEN status = 'up' THEN 1 ELSE 0 END) as successful_checks,
            SUM(CASE WHEN status IN ('down', 'degraded') THEN 1 ELSE 0 END) as failed_checks,
            AVG(response_time_ms) as avg_response_time,
            MIN(response_time_ms) as min_response_time,
            MAX(response_time_ms) as max_response_time
        ")->first();

        if (!$stats || $stats->total_checks == 0) {
            return;
        }

        // Calculate percentiles
        $responseTimes = $query->whereNotNull('response_time_ms')
            ->orderBy('response_time_ms')
            ->pluck('response_time_ms')
            ->toArray();

        $p50 = $this->percentile($responseTimes, 50);
        $p95 = $this->percentile($responseTimes, 95);
        $p99 = $this->percentile($responseTimes, 99);

        // Calculate uptime
        $uptimePercentage = ($stats->successful_checks / $stats->total_checks) * 100;

        // Calculate total downtime (estimate based on check intervals)
        $downtimeSeconds = $this->calculateDowntime($this->monitor, $this->date, $this->region);

        // Count incidents
        $incidentsCount = $this->monitor->incidents()
            ->whereDate('started_at', $this->date)
            ->count();

        DailyStatistic::updateOrCreate(
            [
                'monitor_id' => $this->monitor->id,
                'date' => $this->date,
                'region' => $this->region,
            ],
            [
                'total_checks' => $stats->total_checks,
                'successful_checks' => $stats->successful_checks,
                'failed_checks' => $stats->failed_checks,
                'uptime_percentage' => round($uptimePercentage, 2),
                'avg_response_time_ms' => (int) $stats->avg_response_time,
                'min_response_time_ms' => $stats->min_response_time,
                'max_response_time_ms' => $stats->max_response_time,
                'p50_response_time_ms' => $p50,
                'p95_response_time_ms' => $p95,
                'p99_response_time_ms' => $p99,
                'total_downtime_seconds' => $downtimeSeconds,
                'incidents_count' => $incidentsCount,
            ]
        );

        // Update monitor uptime percentages
        $this->updateMonitorUptime();
    }

    protected function percentile(array $data, int $percentile): ?int
    {
        if (empty($data)) {
            return null;
        }

        $index = ($percentile / 100) * (count($data) - 1);
        $lower = (int) floor($index);
        $upper = (int) ceil($index);

        if ($lower === $upper) {
            return (int) $data[$lower];
        }

        return (int) (($data[$lower] + $data[$upper]) / 2);
    }

    protected function calculateDowntime(Monitor $monitor, string $date, string $region): int
    {
        // Get all down/degraded periods for the day
        $checks = MonitorCheck::where('monitor_id', $monitor->id)
            ->whereDate('checked_at', $date)
            ->when($region !== 'all', fn ($q) => $q->where('region', $region))
            ->orderBy('checked_at')
            ->get(['status', 'checked_at']);

        $downtime = 0;
        $wasDown = false;
        $lastCheck = null;

        foreach ($checks as $check) {
            if ($check->status !== 'up') {
                if (!$wasDown && $lastCheck) {
                    // Transition to down state
                    $wasDown = true;
                }
                if ($wasDown && $lastCheck) {
                    $downtime += $lastCheck->checked_at->diffInSeconds($check->checked_at);
                }
            } else {
                $wasDown = false;
            }
            $lastCheck = $check;
        }

        return $downtime;
    }

    protected function updateMonitorUptime(): void
    {
        // Calculate 24h uptime
        $uptime24h = $this->calculateUptimePercentage(1);

        // Calculate 7d uptime
        $uptime7d = $this->calculateUptimePercentage(7);

        // Calculate 30d uptime
        $uptime30d = $this->calculateUptimePercentage(30);

        $this->monitor->update([
            'uptime_24h' => $uptime24h,
            'uptime_7d' => $uptime7d,
            'uptime_30d' => $uptime30d,
        ]);
    }

    protected function calculateUptimePercentage(int $days): ?float
    {
        $stats = DailyStatistic::where('monitor_id', $this->monitor->id)
            ->where('region', 'all')
            ->where('date', '>=', now()->subDays($days)->toDateString())
            ->selectRaw('SUM(successful_checks) as success, SUM(total_checks) as total')
            ->first();

        if (!$stats || $stats->total == 0) {
            return null;
        }

        return round(($stats->success / $stats->total) * 100, 2);
    }

    public function tags(): array
    {
        return [
            'monitor:' . $this->monitor->id,
            'date:' . $this->date,
        ];
    }
}
