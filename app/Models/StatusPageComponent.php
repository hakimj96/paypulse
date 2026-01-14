<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StatusPageComponent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'status_page_id',
        'monitor_id',
        'name',
        'description',
        'group_name',
        'sort_order',
        'show_uptime',
        'show_response_time',
    ];

    protected function casts(): array
    {
        return [
            'show_uptime' => 'boolean',
            'show_response_time' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function statusPage(): BelongsTo
    {
        return $this->belongsTo(StatusPage::class);
    }

    public function monitor(): BelongsTo
    {
        return $this->belongsTo(Monitor::class);
    }

    public function getStatus(): string
    {
        if (!$this->monitor) {
            return 'unknown';
        }

        return $this->monitor->last_status;
    }

    public function getUptime(int $days = 30): ?float
    {
        if (!$this->monitor || !$this->show_uptime) {
            return null;
        }

        return match ($days) {
            1 => $this->monitor->uptime_24h,
            7 => $this->monitor->uptime_7d,
            30 => $this->monitor->uptime_30d,
            default => null,
        };
    }
}
