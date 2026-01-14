<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Incident extends Model
{
    protected $fillable = [
        'uuid',
        'monitor_id',
        'started_check_id',
        'resolved_check_id',
        'status',
        'cause',
        'title',
        'started_at',
        'acknowledged_at',
        'acknowledged_by',
        'resolved_at',
        'duration_seconds',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'acknowledged_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Incident $incident) {
            if (empty($incident->uuid)) {
                $incident->uuid = Str::uuid();
            }
        });

        static::updating(function (Incident $incident) {
            if ($incident->isDirty('resolved_at') && $incident->resolved_at) {
                $incident->duration_seconds = $incident->started_at->diffInSeconds($incident->resolved_at);
            }
        });
    }

    public function monitor(): BelongsTo
    {
        return $this->belongsTo(Monitor::class);
    }

    public function startedCheck(): BelongsTo
    {
        return $this->belongsTo(MonitorCheck::class, 'started_check_id');
    }

    public function resolvedCheck(): BelongsTo
    {
        return $this->belongsTo(MonitorCheck::class, 'resolved_check_id');
    }

    public function acknowledgedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(IncidentUpdate::class)->orderBy('created_at', 'desc');
    }

    public function alertHistory(): HasMany
    {
        return $this->hasMany(AlertHistory::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNotIn('status', ['resolved']);
    }

    public function scopeResolved(Builder $query): Builder
    {
        return $query->where('status', 'resolved');
    }

    public function isActive(): bool
    {
        return $this->status !== 'resolved';
    }

    public function isResolved(): bool
    {
        return $this->status === 'resolved';
    }

    public function isAcknowledged(): bool
    {
        return $this->acknowledged_at !== null;
    }

    public function acknowledge(User $user): void
    {
        $this->update([
            'acknowledged_at' => now(),
            'acknowledged_by' => $user->id,
            'status' => 'identified',
        ]);
    }

    public function resolve(MonitorCheck $check = null): void
    {
        $this->update([
            'status' => 'resolved',
            'resolved_at' => now(),
            'resolved_check_id' => $check?->id,
        ]);
    }

    public function getDurationForHumans(): string
    {
        if (!$this->resolved_at) {
            $seconds = $this->started_at->diffInSeconds(now());
        } else {
            $seconds = $this->duration_seconds;
        }

        if ($seconds < 60) {
            return "{$seconds} seconds";
        }

        if ($seconds < 3600) {
            $minutes = floor($seconds / 60);
            return "{$minutes} minutes";
        }

        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);

        return "{$hours}h {$minutes}m";
    }
}
