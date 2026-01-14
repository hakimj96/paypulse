<?php

namespace App\Services;

use App\Models\Incident;
use App\Models\Monitor;
use App\Models\MonitorCheck;
use App\Models\ScheduledReport;
use Illuminate\Support\Collection;

class ReportGenerator
{
    public function generate(ScheduledReport $report): array
    {
        $monitors = $report->monitors()->get();
        $period = $this->getPeriodForFrequency($report->frequency);

        $data = [
            'report' => $report,
            'organization' => $report->organization,
            'period' => $period,
            'generated_at' => now(),
        ];

        // Collect data based on report types
        if (in_array('all', $report->report_type) || in_array('uptime', $report->report_type)) {
            $data['uptime'] = $this->getUptimeData($monitors, $period);
        }

        if (in_array('all', $report->report_type) || in_array('incidents', $report->report_type)) {
            $data['incidents'] = $this->getIncidentData($monitors, $period);
        }

        if (in_array('all', $report->report_type) || in_array('response_time', $report->report_type)) {
            $data['response_time'] = $this->getResponseTimeData($monitors, $period);
        }

        // Generate HTML
        $html = view('emails.reports.scheduled', $data)->render();

        $result = ['html' => $html];

        // Generate attachment if needed
        if ($report->format === 'csv') {
            $result['attachment'] = $this->generateCsvAttachment($data);
        }

        return $result;
    }

    protected function getPeriodForFrequency(string $frequency): array
    {
        return match ($frequency) {
            'daily' => [
                'start' => now()->subDay(),
                'end' => now(),
                'label' => 'Last 24 Hours',
            ],
            'weekly' => [
                'start' => now()->subWeek(),
                'end' => now(),
                'label' => 'Last 7 Days',
            ],
            'monthly' => [
                'start' => now()->subMonth(),
                'end' => now(),
                'label' => 'Last 30 Days',
            ],
            default => [
                'start' => now()->subDay(),
                'end' => now(),
                'label' => 'Last 24 Hours',
            ],
        };
    }

    protected function getUptimeData(Collection $monitors, array $period): array
    {
        $uptimeData = [];

        foreach ($monitors as $monitor) {
            $checks = MonitorCheck::where('monitor_id', $monitor->id)
                ->whereBetween('checked_at', [$period['start'], $period['end']])
                ->get();

            $total = $checks->count();
            $successful = $checks->where('status', 'up')->count();
            $uptime = $total > 0 ? ($successful / $total) * 100 : 100;

            $uptimeData[] = [
                'monitor' => $monitor,
                'uptime' => round($uptime, 2),
                'total_checks' => $total,
                'successful_checks' => $successful,
                'failed_checks' => $total - $successful,
            ];
        }

        // Sort by uptime (worst first)
        usort($uptimeData, fn($a, $b) => $a['uptime'] <=> $b['uptime']);

        return [
            'monitors' => $uptimeData,
            'average' => count($uptimeData) > 0
                ? round(array_sum(array_column($uptimeData, 'uptime')) / count($uptimeData), 2)
                : 100,
        ];
    }

    protected function getIncidentData(Collection $monitors, array $period): array
    {
        $monitorIds = $monitors->pluck('id');

        $incidents = Incident::whereIn('monitor_id', $monitorIds)
            ->whereBetween('started_at', [$period['start'], $period['end']])
            ->with('monitor')
            ->orderBy('started_at', 'desc')
            ->get();

        $totalDowntime = $incidents->sum(function ($incident) use ($period) {
            if ($incident->resolved_at) {
                return $incident->duration_seconds;
            }
            return now()->diffInSeconds($incident->started_at);
        });

        return [
            'total' => $incidents->count(),
            'resolved' => $incidents->where('status', 'resolved')->count(),
            'active' => $incidents->where('status', '!=', 'resolved')->count(),
            'total_downtime_seconds' => $totalDowntime,
            'total_downtime_formatted' => $this->formatDuration($totalDowntime),
            'incidents' => $incidents->take(20),
        ];
    }

    protected function getResponseTimeData(Collection $monitors, array $period): array
    {
        $responseData = [];

        foreach ($monitors as $monitor) {
            $checks = MonitorCheck::where('monitor_id', $monitor->id)
                ->whereBetween('checked_at', [$period['start'], $period['end']])
                ->whereNotNull('response_time_ms')
                ->get();

            if ($checks->isEmpty()) {
                continue;
            }

            $responseData[] = [
                'monitor' => $monitor,
                'avg' => round($checks->avg('response_time_ms')),
                'min' => $checks->min('response_time_ms'),
                'max' => $checks->max('response_time_ms'),
                'p95' => $this->calculatePercentile($checks->pluck('response_time_ms')->toArray(), 95),
            ];
        }

        // Sort by average response time (slowest first)
        usort($responseData, fn($a, $b) => $b['avg'] <=> $a['avg']);

        return [
            'monitors' => $responseData,
            'overall_avg' => count($responseData) > 0
                ? round(array_sum(array_column($responseData, 'avg')) / count($responseData))
                : 0,
        ];
    }

    protected function calculatePercentile(array $values, int $percentile): int
    {
        if (empty($values)) {
            return 0;
        }

        sort($values);
        $index = ceil(($percentile / 100) * count($values)) - 1;
        return $values[$index] ?? end($values);
    }

    protected function formatDuration(int $seconds): string
    {
        if ($seconds < 60) {
            return "{$seconds} seconds";
        }

        $minutes = floor($seconds / 60);
        if ($minutes < 60) {
            return "{$minutes} minutes";
        }

        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;

        if ($hours < 24) {
            return "{$hours}h {$remainingMinutes}m";
        }

        $days = floor($hours / 24);
        $remainingHours = $hours % 24;

        return "{$days}d {$remainingHours}h";
    }

    protected function generateCsvAttachment(array $data): array
    {
        $csv = "Monitor,Uptime %,Avg Response Time (ms),Incidents\n";

        foreach ($data['uptime']['monitors'] ?? [] as $uptimeMonitor) {
            $responseTime = '-';
            foreach ($data['response_time']['monitors'] ?? [] as $rtMonitor) {
                if ($rtMonitor['monitor']->id === $uptimeMonitor['monitor']->id) {
                    $responseTime = $rtMonitor['avg'];
                    break;
                }
            }

            $incidentCount = 0;
            foreach ($data['incidents']['incidents'] ?? [] as $incident) {
                if ($incident->monitor_id === $uptimeMonitor['monitor']->id) {
                    $incidentCount++;
                }
            }

            $csv .= sprintf(
                '"%s",%s,%s,%d' . "\n",
                $uptimeMonitor['monitor']->name,
                $uptimeMonitor['uptime'],
                $responseTime,
                $incidentCount
            );
        }

        return [
            'content' => $csv,
            'filename' => 'report-' . now()->format('Y-m-d') . '.csv',
            'mime' => 'text/csv',
        ];
    }
}
