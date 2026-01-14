<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduledReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'created_by',
        'name',
        'frequency',
        'day_of_week',
        'day_of_month',
        'time_of_day',
        'timezone',
        'report_type',
        'monitor_ids',
        'recipients',
        'format',
        'is_active',
        'last_sent_at',
        'next_scheduled_at',
    ];

    protected $casts = [
        'report_type' => 'array',
        'monitor_ids' => 'array',
        'recipients' => 'array',
        'is_active' => 'boolean',
        'last_sent_at' => 'datetime',
        'next_scheduled_at' => 'datetime',
        'time_of_day' => 'datetime:H:i:s',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function monitors()
    {
        if (empty($this->monitor_ids)) {
            return $this->organization->monitors();
        }

        return Monitor::whereIn('id', $this->monitor_ids)
            ->where('organization_id', $this->organization_id);
    }

    public function calculateNextScheduledAt(): void
    {
        $timezone = $this->timezone ?? 'UTC';
        $now = now($timezone);
        $timeOfDay = $this->time_of_day?->format('H:i:s') ?? '09:00:00';

        switch ($this->frequency) {
            case 'daily':
                $next = $now->copy()->setTimeFromTimeString($timeOfDay);
                if ($next->lte($now)) {
                    $next->addDay();
                }
                break;

            case 'weekly':
                $dayOfWeek = $this->day_of_week ?? 'monday';
                $next = $now->copy()->next($dayOfWeek)->setTimeFromTimeString($timeOfDay);
                if ($next->lte($now)) {
                    $next->addWeek();
                }
                break;

            case 'monthly':
                $dayOfMonth = min($this->day_of_month ?? 1, 28);
                $next = $now->copy()->day($dayOfMonth)->setTimeFromTimeString($timeOfDay);
                if ($next->lte($now)) {
                    $next->addMonth();
                }
                break;

            default:
                $next = $now->addDay();
        }

        $this->next_scheduled_at = $next->setTimezone('UTC');
        $this->save();
    }

    public function scopeDue($query)
    {
        return $query->where('is_active', true)
            ->where('next_scheduled_at', '<=', now());
    }

    public function getFrequencyLabelAttribute(): string
    {
        return match ($this->frequency) {
            'daily' => 'Daily at ' . ($this->time_of_day?->format('g:i A') ?? '9:00 AM'),
            'weekly' => 'Weekly on ' . ucfirst($this->day_of_week ?? 'Monday') . ' at ' . ($this->time_of_day?->format('g:i A') ?? '9:00 AM'),
            'monthly' => 'Monthly on day ' . ($this->day_of_month ?? 1) . ' at ' . ($this->time_of_day?->format('g:i A') ?? '9:00 AM'),
            default => $this->frequency,
        };
    }
}
