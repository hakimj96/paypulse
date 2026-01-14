<?php

namespace App\Jobs;

use App\Events\MonitorChecked;
use App\Models\Monitor;
use App\Models\MonitorCheck;
use App\Models\MonitorMetric;
use App\Services\MonitorChecker\MonitorCheckerManager;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ExecuteMonitorCheck implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;
    public int $timeout = 120;

    public function __construct(
        public Monitor $monitor,
        public string $region = 'my'
    ) {
        $this->onQueue('monitors');
    }

    public function handle(MonitorCheckerManager $checker): void
    {
        // Skip if monitor is no longer active
        if (!$this->monitor->is_active || $this->monitor->is_paused) {
            return;
        }

        // Skip if in maintenance window
        if ($this->monitor->isInMaintenance()) {
            return;
        }

        $result = $checker->check($this->monitor);
        $now = now();

        // Create the check record
        $check = MonitorCheck::create([
            'monitor_id' => $this->monitor->id,
            'region' => $this->region,
            'status' => $result->status,
            'response_time_ms' => $result->responseTimeMs,
            'dns_time_ms' => $result->dnsTimeMs,
            'connect_time_ms' => $result->connectTimeMs,
            'tls_time_ms' => $result->tlsTimeMs,
            'ttfb_ms' => $result->ttfbMs,
            'download_time_ms' => $result->downloadTimeMs,
            'status_code' => $result->statusCode,
            'response_size_bytes' => $result->responseSizeBytes,
            'response_headers' => $result->responseHeaders,
            'response_body_preview' => $result->responseBodyPreview,
            'error_type' => $result->errorType,
            'error_message' => $result->errorMessage,
            'ssl_expires_at' => $result->sslExpiresAt,
            'ssl_issuer' => $result->sslIssuer,
            'assertions_passed' => $result->assertionsPassed,
            'assertions_results' => $result->assertionsResults,
            'checked_at' => $now,
        ]);

        // Create metric record for time-series data
        MonitorMetric::create([
            'monitor_id' => $this->monitor->id,
            'region' => $this->region,
            'checked_at' => $now,
            'response_time_ms' => $result->responseTimeMs,
            'is_up' => $result->isUp(),
            'status_code' => $result->statusCode,
        ]);

        // Update monitor status
        $this->monitor->update([
            'last_checked_at' => $now,
            'last_status' => $result->status,
            'last_response_time_ms' => $result->responseTimeMs,
            'last_status_code' => $result->statusCode,
        ]);

        // Dispatch event for further processing
        event(new MonitorChecked($this->monitor, $check, $result));
    }

    public function tags(): array
    {
        return [
            'monitor:' . $this->monitor->id,
            'region:' . $this->region,
        ];
    }
}
