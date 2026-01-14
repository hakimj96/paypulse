<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonitorMetric extends Model
{
    public $timestamps = false;
    public $incrementing = false;

    protected $primaryKey = ['monitor_id', 'region', 'checked_at'];

    protected $fillable = [
        'monitor_id',
        'region',
        'checked_at',
        'response_time_ms',
        'is_up',
        'status_code',
    ];

    protected function casts(): array
    {
        return [
            'checked_at' => 'datetime',
            'is_up' => 'boolean',
        ];
    }

    public function monitor(): BelongsTo
    {
        return $this->belongsTo(Monitor::class);
    }

    protected function setKeysForSaveQuery($query)
    {
        return $query
            ->where('monitor_id', $this->getAttribute('monitor_id'))
            ->where('region', $this->getAttribute('region'))
            ->where('checked_at', $this->getAttribute('checked_at'));
    }
}
