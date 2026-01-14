<?php

namespace App\Services\AlertDispatcher;

use App\Models\AlertChannel;
use App\Models\Incident;
use Illuminate\Support\Facades\Http;

class SlackDispatcher implements AlertDispatcherInterface
{
    public function supports(string $channelType): bool
    {
        return $channelType === 'slack';
    }

    public function send(AlertChannel $channel, Incident $incident, string $alertType): AlertResult
    {
        try {
            $config = $channel->config;
            $webhookUrl = $config['webhook_url'] ?? null;

            if (!$webhookUrl) {
                return AlertResult::failure('No Slack webhook URL configured');
            }

            $monitor = $incident->monitor;
            $payload = $this->buildSlackMessage($monitor, $incident, $alertType);

            $response = Http::timeout(10)->post($webhookUrl, $payload);

            if ($response->successful()) {
                return AlertResult::success(
                    request: ['webhook_url' => '***', 'payload' => $payload],
                    response: ['status' => $response->status()]
                );
            }

            return AlertResult::failure(
                "Slack API returned HTTP {$response->status()}: {$response->body()}",
                request: ['payload' => $payload]
            );
        } catch (\Throwable $e) {
            return AlertResult::failure($e->getMessage());
        }
    }

    public function sendTest(AlertChannel $channel, array $data): AlertResult
    {
        try {
            $config = $channel->config;
            $webhookUrl = $config['webhook_url'] ?? null;

            if (!$webhookUrl) {
                return AlertResult::failure('No Slack webhook URL configured');
            }

            $title = $data['title'] ?? 'Test Alert from PayPulse';
            $message = $data['message'] ?? 'This is a test notification to verify your alert channel configuration.';

            $payload = [
                'username' => 'PayPulse',
                'icon_emoji' => ':satellite:',
                'attachments' => [
                    [
                        'color' => '#28a745',
                        'title' => ":white_check_mark: {$title}",
                        'text' => $message,
                        'footer' => 'PayPulse',
                        'ts' => now()->timestamp,
                    ],
                ],
            ];

            $response = Http::timeout(10)->post($webhookUrl, $payload);

            if ($response->successful()) {
                return AlertResult::success(
                    request: ['webhook_url' => '***', 'payload' => $payload],
                    response: ['status' => $response->status()]
                );
            }

            return AlertResult::failure(
                "Slack API returned HTTP {$response->status()}: {$response->body()}",
                request: ['payload' => $payload]
            );
        } catch (\Throwable $e) {
            return AlertResult::failure($e->getMessage());
        }
    }

    protected function buildSlackMessage($monitor, Incident $incident, string $alertType): array
    {
        $color = match ($alertType) {
            'down' => '#dc3545',
            'up', 'recovered' => '#28a745',
            'degraded' => '#ffc107',
            default => '#6c757d',
        };

        $emoji = match ($alertType) {
            'down' => ':red_circle:',
            'up', 'recovered' => ':large_green_circle:',
            'degraded' => ':large_yellow_circle:',
            default => ':white_circle:',
        };

        $status = match ($alertType) {
            'down' => 'DOWN',
            'up', 'recovered' => 'RECOVERED',
            'degraded' => 'DEGRADED',
            default => strtoupper($alertType),
        };

        $fields = [
            [
                'title' => 'Monitor',
                'value' => $monitor->name,
                'short' => true,
            ],
            [
                'title' => 'Status',
                'value' => $status,
                'short' => true,
            ],
            [
                'title' => 'URL',
                'value' => $monitor->url,
                'short' => false,
            ],
        ];

        if ($incident->cause) {
            $fields[] = [
                'title' => 'Cause',
                'value' => $incident->cause,
                'short' => true,
            ];
        }

        if ($alertType === 'recovered' && $incident->duration_seconds) {
            $fields[] = [
                'title' => 'Duration',
                'value' => $incident->getDurationForHumans(),
                'short' => true,
            ];
        }

        return [
            'username' => 'PayPulse',
            'icon_emoji' => ':satellite:',
            'attachments' => [
                [
                    'color' => $color,
                    'title' => "{$emoji} {$monitor->name} is {$status}",
                    'fields' => $fields,
                    'footer' => 'PayPulse',
                    'ts' => now()->timestamp,
                ],
            ],
        ];
    }
}
