<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class AlertChannel extends Model
{
    protected $fillable = [
        'uuid',
        'organization_id',
        'name',
        'type',
        'config',
        'is_active',
        'is_verified',
        'verified_at',
        'last_used_at',
        'failure_count',
    ];

    protected function casts(): array
    {
        return [
            'config' => 'encrypted:array',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
            'verified_at' => 'datetime',
            'last_used_at' => 'datetime',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (AlertChannel $channel) {
            if (empty($channel->uuid)) {
                $channel->uuid = Str::uuid();
            }
        });
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function alertPolicies(): BelongsToMany
    {
        return $this->belongsToMany(AlertPolicy::class, 'alert_policy_channels')
            ->withPivot('delay_minutes', 'sort_order');
    }

    public function alertHistory(): HasMany
    {
        return $this->hasMany(AlertHistory::class);
    }

    public function markAsUsed(): void
    {
        $this->update(['last_used_at' => now()]);
    }

    public function incrementFailureCount(): void
    {
        $this->increment('failure_count');
    }

    public function resetFailureCount(): void
    {
        $this->update(['failure_count' => 0]);
    }

    public function verify(): void
    {
        $this->update([
            'is_verified' => true,
            'verified_at' => now(),
        ]);
    }

    public function needsVerification(): bool
    {
        return !$this->is_verified && in_array($this->type, ['email', 'telegram', 'sms']);
    }
}
