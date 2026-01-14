<?php

namespace App\Jobs;

use App\Models\AlertChannel;
use App\Models\AlertHistory;
use App\Models\Incident;
use App\Services\AlertDispatcher\AlertDispatcherManager;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendAlert implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60;
    public int $timeout = 30;

    public function __construct(
        public Incident $incident,
        public AlertChannel $channel,
        public string $alertType
    ) {
        $this->onQueue('alerts');
    }

    public function handle(AlertDispatcherManager $dispatcher): void
    {
        // Skip if channel is inactive
        if (!$this->channel->is_active) {
            return;
        }

        // Create alert history record
        $history = AlertHistory::create([
            'incident_id' => $this->incident->id,
            'alert_channel_id' => $this->channel->id,
            'alert_type' => $this->alertType,
            'status' => 'pending',
        ]);

        $result = $dispatcher->dispatch($this->channel, $this->incident, $this->alertType);

        if ($result->success) {
            $history->update([
                'status' => 'sent',
                'sent_at' => now(),
                'request_payload' => $result->requestPayload,
                'response_payload' => $result->responsePayload,
            ]);

            $this->channel->markAsUsed();
            $this->channel->resetFailureCount();
        } else {
            $history->update([
                'status' => 'failed',
                'failed_at' => now(),
                'error_message' => $result->errorMessage,
                'request_payload' => $result->requestPayload,
                'response_payload' => $result->responsePayload,
                'retry_count' => $this->attempts(),
            ]);

            $this->channel->incrementFailureCount();

            // Retry if we haven't exhausted attempts
            if ($this->attempts() < $this->tries) {
                throw new \Exception($result->errorMessage);
            }
        }
    }

    public function failed(\Throwable $exception): void
    {
        AlertHistory::where('incident_id', $this->incident->id)
            ->where('alert_channel_id', $this->channel->id)
            ->latest()
            ->first()
            ?->update([
                'status' => 'failed',
                'failed_at' => now(),
                'error_message' => $exception->getMessage(),
            ]);
    }

    public function tags(): array
    {
        return [
            'incident:' . $this->incident->id,
            'channel:' . $this->channel->id,
            'type:' . $this->alertType,
        ];
    }
}
