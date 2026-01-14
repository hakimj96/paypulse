<?php

namespace App\Events;

use App\Models\Monitor;
use App\Models\MonitorCheck;
use App\Services\MonitorChecker\CheckResult;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MonitorChecked implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Monitor $monitor,
        public MonitorCheck $check,
        public CheckResult $result
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('organization.' . $this->monitor->organization_id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'monitor_id' => $this->monitor->id,
            'monitor_name' => $this->monitor->name,
            'status' => $this->check->status,
            'response_time_ms' => $this->check->response_time_ms,
            'status_code' => $this->check->status_code,
            'checked_at' => $this->check->checked_at->toIso8601String(),
        ];
    }

    public function broadcastAs(): string
    {
        return 'monitor.checked';
    }
}
