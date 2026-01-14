<?php

namespace App\Services\AlertDispatcher;

use App\Models\AlertChannel;
use App\Models\Incident;

interface AlertDispatcherInterface
{
    public function send(AlertChannel $channel, Incident $incident, string $alertType): AlertResult;

    public function sendTest(AlertChannel $channel, array $data): AlertResult;

    public function supports(string $channelType): bool;
}
