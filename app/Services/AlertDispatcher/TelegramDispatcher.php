<?php

namespace App\Services\AlertDispatcher;

use App\Models\AlertChannel;
use App\Models\Incident;
use Illuminate\Support\Facades\Http;

class TelegramDispatcher implements AlertDispatcherInterface
{
    protected string $apiBase = 'https://api.telegram.org/bot';

    public function supports(string $channelType): bool
    {
        return $channelType === 'telegram';
    }

    public function send(AlertChannel $channel, Incident $incident, string $alertType): AlertResult
    {
        try {
            $config = $channel->config;
            $botToken = $config['bot_token'] ?? null;
            $chatId = $config['chat_id'] ?? null;

            if (!$botToken || !$chatId) {
                return AlertResult::failure('Telegram bot_token and chat_id are required');
            }

            $monitor = $incident->monitor;
            $message = $this->buildMessage($monitor, $incident, $alertType);

            $url = "{$this->apiBase}{$botToken}/sendMessage";
            $payload = [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ];

            $response = Http::timeout(10)->post($url, $payload);
            $data = $response->json();

            if ($response->successful() && ($data['ok'] ?? false)) {
                return AlertResult::success(
                    messageId: (string) ($data['result']['message_id'] ?? null),
                    request: ['chat_id' => $chatId],
                    response: $data
                );
            }

            $errorDescription = $data['description'] ?? 'Unknown error';
            return AlertResult::failure(
                "Telegram API error: {$errorDescription}",
                request: ['chat_id' => $chatId],
                response: $data
            );
        } catch (\Throwable $e) {
            return AlertResult::failure($e->getMessage());
        }
    }

    public function sendTest(AlertChannel $channel, array $data): AlertResult
    {
        try {
            $config = $channel->config;
            $botToken = $config['bot_token'] ?? null;
            $chatId = $config['chat_id'] ?? null;

            if (!$botToken || !$chatId) {
                return AlertResult::failure('Telegram bot_token and chat_id are required');
            }

            $title = $data['title'] ?? 'Test Alert';
            $message = $data['message'] ?? 'This is a test notification.';

            $text = "\xE2\x9C\x85 <b>{$title}</b>\n\n{$message}\n\n<i>PayPulse</i>";

            $url = "{$this->apiBase}{$botToken}/sendMessage";
            $payload = [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ];

            $response = Http::timeout(10)->post($url, $payload);
            $responseData = $response->json();

            if ($response->successful() && ($responseData['ok'] ?? false)) {
                return AlertResult::success(
                    messageId: (string) ($responseData['result']['message_id'] ?? null),
                    request: ['chat_id' => $chatId],
                    response: $responseData
                );
            }

            $errorDescription = $responseData['description'] ?? 'Unknown error';
            return AlertResult::failure(
                "Telegram API error: {$errorDescription}",
                request: ['chat_id' => $chatId],
                response: $responseData
            );
        } catch (\Throwable $e) {
            return AlertResult::failure($e->getMessage());
        }
    }

    protected function buildMessage($monitor, Incident $incident, string $alertType): string
    {
        $emoji = match ($alertType) {
            'down' => "\xF0\x9F\x94\xB4", // Red circle
            'up', 'recovered' => "\xF0\x9F\x9F\xA2", // Green circle
            'degraded' => "\xF0\x9F\x9F\xA1", // Yellow circle
            default => "\xE2\x9A\xAA", // White circle
        };

        $status = match ($alertType) {
            'down' => 'DOWN',
            'up', 'recovered' => 'RECOVERED',
            'degraded' => 'DEGRADED',
            default => strtoupper($alertType),
        };

        $lines = [
            "{$emoji} <b>{$monitor->name}</b> is {$status}",
            "",
            "<b>URL:</b> <code>{$monitor->url}</code>",
        ];

        if ($incident->cause) {
            $lines[] = "<b>Cause:</b> {$incident->cause}";
        }

        $lines[] = "<b>Time:</b> " . now()->format('Y-m-d H:i:s T');

        if ($alertType === 'recovered' && $incident->duration_seconds) {
            $lines[] = "<b>Duration:</b> {$incident->getDurationForHumans()}";
        }

        $lines[] = "";
        $lines[] = "<i>PayPulse</i>";

        return implode("\n", $lines);
    }
}
