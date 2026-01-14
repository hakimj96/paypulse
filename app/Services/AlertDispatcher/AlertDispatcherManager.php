<?php

namespace App\Services\AlertDispatcher;

use App\Models\AlertChannel;
use App\Models\Incident;

class AlertDispatcherManager
{
    protected array $dispatchers = [];

    public function __construct()
    {
        $this->registerDispatchers();
    }

    protected function registerDispatchers(): void
    {
        $this->dispatchers = [
            'email' => new EmailDispatcher(),
            'webhook' => new WebhookDispatcher(),
            'slack' => new SlackDispatcher(),
            'telegram' => new TelegramDispatcher(),
        ];
    }

    public function driver(string $type): AlertDispatcherInterface
    {
        if (!isset($this->dispatchers[$type])) {
            throw new \InvalidArgumentException("Alert channel type '{$type}' is not supported");
        }

        return $this->dispatchers[$type];
    }

    public function dispatch(AlertChannel $channel, Incident $incident, string $alertType): AlertResult
    {
        $dispatcher = $this->getDispatcherFor($channel->type);

        if (!$dispatcher) {
            return AlertResult::failure("Alert channel type '{$channel->type}' is not supported");
        }

        return $dispatcher->send($channel, $incident, $alertType);
    }

    public function sendTest(AlertChannel $channel, array $data): AlertResult
    {
        $dispatcher = $this->getDispatcherFor($channel->type);

        if (!$dispatcher) {
            return AlertResult::failure("Alert channel type '{$channel->type}' is not supported");
        }

        return $dispatcher->sendTest($channel, $data);
    }

    protected function getDispatcherFor(string $type): ?AlertDispatcherInterface
    {
        return $this->dispatchers[$type] ?? null;
    }

    public function getSupportedTypes(): array
    {
        return array_keys($this->dispatchers);
    }
}
