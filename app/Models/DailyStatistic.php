<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyStatistic extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'monitor_id',
        'date',
        'region',
        'total_checks',
        'successful_checks',
        'failed_checks',
        'uptime_percentage',
        'avg_response_time_ms',
        'min_response_time_ms',
        'max_response_time_ms',
        'p50_response_time_ms',
        'p95_response_time_ms',
        'p99_response_time_ms',
        'total_downtime_seconds',
        'incidents_count',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'uptime_percentage' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function monitor(): BelongsTo
    {
        return $this->belongsTo(Monitor::class);
    }
}
