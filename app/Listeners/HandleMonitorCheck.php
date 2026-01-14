<?php

namespace App\Listeners;

use App\Events\IncidentCreated;
use App\Events\IncidentResolved;
use App\Events\MonitorChecked;
use App\Models\Incident;

class HandleMonitorCheck
{
    public function handle(MonitorChecked $event): void
    {
        $monitor = $event->monitor;
        $check = $event->check;
        $result = $event->result;

        // Get the active incident if any
        $activeIncident = $monitor->activeIncident();

        if ($result->isUp()) {
            // Monitor is up
            if ($activeIncident && $activeIncident->isActive()) {
                // Resolve the incident
                $activeIncident->resolve($check);
                event(new IncidentResolved($monitor, $activeIncident->fresh()));
            }
        } else {
            // Monitor is down or degraded
            if (!$activeIncident || $activeIncident->isResolved()) {
                // Create new incident
                $incident = $this->createIncident($monitor, $check, $result);
                event(new IncidentCreated($monitor, $incident));
            }
        }
    }

    protected function createIncident($monitor, $check, $result): Incident
    {
        $cause = $this->determineCause($result);

        return Incident::create([
            'monitor_id' => $monitor->id,
            'started_check_id' => $check->id,
            'status' => 'investigating',
            'cause' => $cause,
            'title' => $this->generateTitle($monitor, $cause),
            'started_at' => now(),
        ]);
    }

    protected function determineCause($result): string
    {
        if ($result->errorType) {
            return match ($result->errorType) {
                'ssl_expired', 'ssl_error', 'ssl_no_certificate', 'ssl_parse_error' => 'ssl_error',
                'timeout', 'connection_error' => 'timeout',
                'too_many_redirects' => 'downtime',
                'degraded' => $result->assertionsPassed === false ? 'assertion_failed' : 'degraded',
                default => 'downtime',
            };
        }

        if (!$result->assertionsPassed) {
            return 'assertion_failed';
        }

        return $result->isDegraded() ? 'degraded' : 'downtime';
    }

    protected function generateTitle($monitor, string $cause): string
    {
        $prefix = match ($cause) {
            'ssl_error', 'ssl_expiry' => 'SSL Certificate Issue',
            'timeout' => 'Connection Timeout',
            'degraded' => 'Performance Degradation',
            'assertion_failed' => 'Assertion Failed',
            default => 'Service Outage',
        };

        return "{$prefix}: {$monitor->name}";
    }
}
