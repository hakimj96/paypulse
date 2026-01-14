<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MonitorCheck extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'monitor_id',
        'region',
        'status',
        'response_time_ms',
        'dns_time_ms',
        'connect_time_ms',
        'tls_time_ms',
        'ttfb_ms',
        'download_time_ms',
        'status_code',
        'response_size_bytes',
        'response_headers',
        'response_body_preview',
        'error_type',
        'error_message',
        'ssl_expires_at',
        'ssl_issuer',
        'assertions_passed',
        'assertions_results',
        'checked_at',
    ];

    protected function casts(): array
    {
        return [
            'response_headers' => 'array',
            'assertions_results' => 'array',
            'assertions_passed' => 'boolean',
            'ssl_expires_at' => 'datetime',
            'checked_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function monitor(): BelongsTo
    {
        return $this->belongsTo(Monitor::class);
    }

    public function startedIncident(): HasOne
    {
        return $this->hasOne(Incident::class, 'started_check_id');
    }

    public function resolvedIncident(): HasOne
    {
        return $this->hasOne(Incident::class, 'resolved_check_id');
    }

    public function isUp(): bool
    {
        return $this->status === 'up';
    }

    public function isDown(): bool
    {
        return $this->status === 'down';
    }

    public function isDegraded(): bool
    {
        return $this->status === 'degraded';
    }

    public function hasError(): bool
    {
        return !empty($this->error_type);
    }

    public function getSslDaysUntilExpiry(): ?int
    {
        if (!$this->ssl_expires_at) {
            return null;
        }

        return (int) now()->diffInDays($this->ssl_expires_at, false);
    }

    public function isSslExpiringSoon(int $days = 30): bool
    {
        $daysUntilExpiry = $this->getSslDaysUntilExpiry();

        return $daysUntilExpiry !== null && $daysUntilExpiry <= $days && $daysUntilExpiry >= 0;
    }
}
