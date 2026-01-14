<?php

namespace App\Services\AlertDispatcher;

use App\Models\AlertChannel;
use App\Models\Incident;
use Illuminate\Support\Facades\Mail;

class EmailDispatcher implements AlertDispatcherInterface
{
    public function supports(string $channelType): bool
    {
        return $channelType === 'email';
    }

    public function send(AlertChannel $channel, Incident $incident, string $alertType): AlertResult
    {
        try {
            $config = $channel->config;
            $recipients = (array) ($config['recipients'] ?? [$config['email'] ?? null]);
            $recipients = array_filter($recipients);

            if (empty($recipients)) {
                return AlertResult::failure('No email recipients configured');
            }

            $monitor = $incident->monitor;
            $subject = $this->getSubject($monitor, $alertType);
            $body = $this->getBody($monitor, $incident, $alertType);

            Mail::raw($body, function ($message) use ($recipients, $subject) {
                $message->to($recipients)
                    ->subject($subject);
            });

            return AlertResult::success(
                request: ['recipients' => $recipients, 'subject' => $subject],
                response: ['sent' => true]
            );
        } catch (\Throwable $e) {
            return AlertResult::failure($e->getMessage());
        }
    }

    protected function getSubject($monitor, string $alertType): string
    {
        $status = match ($alertType) {
            'down' => 'DOWN',
            'up', 'recovered' => 'RECOVERED',
            'degraded' => 'DEGRADED',
            default => strtoupper($alertType),
        };

        return "[PayPulse] {$status}: {$monitor->name}";
    }

    public function sendTest(AlertChannel $channel, array $data): AlertResult
    {
        try {
            $config = $channel->config;
            $recipients = (array) ($config['recipients'] ?? [$config['email'] ?? null]);
            $recipients = array_filter($recipients);

            if (empty($recipients)) {
                return AlertResult::failure('No email recipients configured');
            }

            $title = $data['title'] ?? 'Test Alert from PayPulse';
            $message = $data['message'] ?? 'This is a test notification to verify your alert channel configuration.';

            $body = "{$title}\n\n{$message}\n\n---\nPayPulse - API Monitoring for Malaysian Fintechs";

            Mail::raw($body, function ($mail) use ($recipients, $title) {
                $mail->to($recipients)->subject("[PayPulse] {$title}");
            });

            return AlertResult::success(
                request: ['recipients' => $recipients, 'subject' => $title],
                response: ['sent' => true]
            );
        } catch (\Throwable $e) {
            return AlertResult::failure($e->getMessage());
        }
    }

    protected function getBody($monitor, Incident $incident, string $alertType): string
    {
        $status = match ($alertType) {
            'down' => 'is DOWN',
            'up', 'recovered' => 'has RECOVERED',
            'degraded' => 'is DEGRADED',
            default => "status: {$alertType}",
        };

        $lines = [
            "Monitor: {$monitor->name}",
            "Status: {$status}",
            "URL: {$monitor->url}",
            "",
            "Time: " . now()->format('Y-m-d H:i:s T'),
        ];

        if ($incident->cause) {
            $lines[] = "Cause: {$incident->cause}";
        }

        if ($alertType === 'recovered' && $incident->duration_seconds) {
            $lines[] = "Duration: {$incident->getDurationForHumans()}";
        }

        $lines[] = "";
        $lines[] = "---";
        $lines[] = "PayPulse - API Monitoring for Malaysian Fintechs";

        return implode("\n", $lines);
    }
}
