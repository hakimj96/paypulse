<?php

namespace App\Services\AlertDispatcher;

use App\Models\AlertChannel;
use App\Models\Incident;
use Illuminate\Support\Facades\Http;

class WebhookDispatcher implements AlertDispatcherInterface
{
    public function supports(string $channelType): bool
    {
        return $channelType === 'webhook';
    }

    public function send(AlertChannel $channel, Incident $incident, string $alertType): AlertResult
    {
        try {
            $config = $channel->config;
            $url = $config['url'] ?? null;

            if (!$url) {
                return AlertResult::failure('No webhook URL configured');
            }

            $monitor = $incident->monitor;
            $payload = $this->buildPayload($monitor, $incident, $alertType);

            $headers = ['Content-Type' => 'application/json'];

            // Add custom headers if configured
            if (!empty($config['headers'])) {
                $headers = array_merge($headers, $config['headers']);
            }

            // Add secret header if configured
            if (!empty($config['secret'])) {
                $signature = hash_hmac('sha256', json_encode($payload), $config['secret']);
                $headers['X-PayPulse-Signature'] = $signature;
            }

            $response = Http::timeout(10)
                ->withHeaders($headers)
                ->post($url, $payload);

            if ($response->successful()) {
                return AlertResult::success(
                    request: ['url' => $url, 'payload' => $payload],
                    response: [
                        'status' => $response->status(),
                        'body' => $response->json() ?? $response->body(),
                    ]
                );
            }

            return AlertResult::failure(
                "Webhook returned HTTP {$response->status()}",
                request: ['url' => $url, 'payload' => $payload],
                response: [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]
            );
        } catch (\Throwable $e) {
            return AlertResult::failure($e->getMessage());
        }
    }

    public function sendTest(AlertChannel $channel, array $data): AlertResult
    {
        try {
            $config = $channel->config;
            $url = $config['url'] ?? null;

            if (!$url) {
                return AlertResult::failure('No webhook URL configured');
            }

            $title = $data['title'] ?? 'Test Alert from PayPulse';
            $message = $data['message'] ?? 'This is a test notification to verify your alert channel configuration.';

            $payload = [
                'event' => 'test',
                'timestamp' => now()->toIso8601String(),
                'title' => $title,
                'message' => $message,
            ];

            $headers = ['Content-Type' => 'application/json'];

            if (!empty($config['headers'])) {
                $headers = array_merge($headers, $config['headers']);
            }

            if (!empty($config['secret'])) {
                $signature = hash_hmac('sha256', json_encode($payload), $config['secret']);
                $headers['X-PayPulse-Signature'] = $signature;
            }

            $response = Http::timeout(10)
                ->withHeaders($headers)
                ->post($url, $payload);

            if ($response->successful()) {
                return AlertResult::success(
                    request: ['url' => $url, 'payload' => $payload],
                    response: [
                        'status' => $response->status(),
                        'body' => $response->json() ?? $response->body(),
                    ]
                );
            }

            return AlertResult::failure(
                "Webhook returned HTTP {$response->status()}",
                request: ['url' => $url, 'payload' => $payload],
                response: [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]
            );
        } catch (\Throwable $e) {
            return AlertResult::failure($e->getMessage());
        }
    }

    protected function buildPayload($monitor, Incident $incident, string $alertType): array
    {
        return [
            'event' => "monitor.{$alertType}",
            'timestamp' => now()->toIso8601String(),
            'monitor' => [
                'id' => $monitor->uuid,
                'name' => $monitor->name,
                'url' => $monitor->url,
                'type' => $monitor->type,
            ],
            'incident' => [
                'id' => $incident->uuid,
                'status' => $incident->status,
                'cause' => $incident->cause,
                'started_at' => $incident->started_at->toIso8601String(),
                'resolved_at' => $incident->resolved_at?->toIso8601String(),
                'duration_seconds' => $incident->duration_seconds,
            ],
            'check' => [
                'status' => $monitor->last_status,
                'response_time_ms' => $monitor->last_response_time_ms,
                'status_code' => $monitor->last_status_code,
            ],
        ];
    }
}
