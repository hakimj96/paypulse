<?php

namespace App\Listeners;

use App\Events\IncidentCreated;
use App\Events\IncidentResolved;
use App\Jobs\SendAlert;

class DispatchAlerts
{
    public function handleIncidentCreated(IncidentCreated $event): void
    {
        $monitor = $event->monitor;
        $incident = $event->incident;

        // Skip if in maintenance window
        if ($monitor->isInMaintenance()) {
            return;
        }

        $alertType = match ($incident->cause) {
            'degraded' => 'degraded',
            default => 'down',
        };

        $this->sendAlerts($monitor, $incident, $alertType);
    }

    public function handleIncidentResolved(IncidentResolved $event): void
    {
        $monitor = $event->monitor;
        $incident = $event->incident;

        $this->sendAlerts($monitor, $incident, 'recovered');
    }

    protected function sendAlerts($monitor, $incident, string $alertType): void
    {
        // Get all alert policies for this monitor
        $policies = $monitor->alertPolicies()
            ->where('is_active', true)
            ->with(['channels' => function ($query) {
                $query->where('is_active', true)
                    ->where('is_verified', true);
            }])
            ->get();

        // If no specific policies, use default organization policy
        if ($policies->isEmpty()) {
            $policies = $monitor->organization
                ->alertPolicies()
                ->where('is_default', true)
                ->where('is_active', true)
                ->with(['channels' => function ($query) {
                    $query->where('is_active', true)
                        ->where('is_verified', true);
                }])
                ->get();
        }

        foreach ($policies as $policy) {
            // Check cooldown
            if (!$this->shouldSendAlert($incident, $policy)) {
                continue;
            }

            foreach ($policy->channels as $channel) {
                $delay = $channel->pivot->delay_minutes ?? 0;

                SendAlert::dispatch($incident, $channel, $alertType)
                    ->delay(now()->addMinutes($delay));
            }
        }
    }

    protected function shouldSendAlert($incident, $policy): bool
    {
        // Check if we recently sent an alert for this incident
        $lastAlert = $incident->alertHistory()
            ->latest()
            ->first();

        if (!$lastAlert) {
            return true;
        }

        $cooldownMinutes = $policy->cooldown_minutes ?? config('paypulse.alerts.cooldown_minutes', 5);

        return $lastAlert->created_at->addMinutes($cooldownMinutes)->isPast();
    }

    public function subscribe($events): array
    {
        return [
            IncidentCreated::class => 'handleIncidentCreated',
            IncidentResolved::class => 'handleIncidentResolved',
        ];
    }
}
