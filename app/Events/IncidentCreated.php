<?php

namespace App\Events;

use App\Models\Incident;
use App\Models\Monitor;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class IncidentCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Monitor $monitor,
        public Incident $incident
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
            'incident_id' => $this->incident->id,
            'monitor_id' => $this->monitor->id,
            'monitor_name' => $this->monitor->name,
            'status' => $this->incident->status,
            'cause' => $this->incident->cause,
            'started_at' => $this->incident->started_at->toIso8601String(),
        ];
    }

    public function broadcastAs(): string
    {
        return 'incident.created';
    }
}
