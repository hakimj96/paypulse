<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;

class Monitor extends Model
{
    use Searchable;

    protected $fillable = [
        'uuid',
        'organization_id',
        'name',
        'type',
        'url',
        'method',
        'headers',
        'body',
        'body_type',
        'timeout_seconds',
        'check_interval_seconds',
        'regions',
        'is_active',
        'is_paused',
        'verify_ssl',
        'follow_redirects',
        'max_redirects',
        'expected_status_codes',
        'auth_type',
        'auth_config',
        'last_checked_at',
        'last_status',
        'last_response_time_ms',
        'last_status_code',
        'uptime_24h',
        'uptime_7d',
        'uptime_30d',
        'tags',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'headers' => 'array',
            'regions' => 'array',
            'expected_status_codes' => 'array',
            'auth_config' => 'encrypted:array',
            'tags' => 'array',
            'is_active' => 'boolean',
            'is_paused' => 'boolean',
            'verify_ssl' => 'boolean',
            'follow_redirects' => 'boolean',
            'last_checked_at' => 'datetime',
            'uptime_24h' => 'decimal:2',
            'uptime_7d' => 'decimal:2',
            'uptime_30d' => 'decimal:2',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Monitor $monitor) {
            if (empty($monitor->uuid)) {
                $monitor->uuid = Str::uuid();
            }
        });
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function checks(): HasMany
    {
        return $this->hasMany(MonitorCheck::class);
    }

    public function latestCheck(): ?MonitorCheck
    {
        return $this->checks()->latest('checked_at')->first();
    }

    public function assertions(): HasMany
    {
        return $this->hasMany(MonitorAssertion::class)->orderBy('sort_order');
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }

    public function activeIncident(): ?Incident
    {
        return $this->incidents()->whereNotIn('status', ['resolved'])->latest()->first();
    }

    public function metrics(): HasMany
    {
        return $this->hasMany(MonitorMetric::class);
    }

    public function dailyStatistics(): HasMany
    {
        return $this->hasMany(DailyStatistic::class);
    }

    public function alertPolicies(): BelongsToMany
    {
        return $this->belongsToMany(AlertPolicy::class, 'monitor_alert_policies');
    }

    public function maintenanceWindows(): BelongsToMany
    {
        return $this->belongsToMany(MaintenanceWindow::class, 'maintenance_monitors');
    }

    public function statusPageComponents(): HasMany
    {
        return $this->hasMany(StatusPageComponent::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('is_paused', false);
    }

    public function scopeNeedsCheck(Builder $query): Builder
    {
        return $query->active()
            ->where(function ($q) {
                $q->whereNull('last_checked_at')
                    ->orWhereRaw('last_checked_at <= DATE_SUB(NOW(), INTERVAL check_interval_seconds SECOND)');
            });
    }

    public function isUp(): bool
    {
        return $this->last_status === 'up';
    }

    public function isDown(): bool
    {
        return $this->last_status === 'down';
    }

    public function isDegraded(): bool
    {
        return $this->last_status === 'degraded';
    }

    public function isInMaintenance(): bool
    {
        return $this->maintenanceWindows()
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->exists();
    }

    public function getNextCheckAt(): ?\DateTime
    {
        if (!$this->last_checked_at) {
            return now();
        }

        return $this->last_checked_at->addSeconds($this->check_interval_seconds);
    }

    /**
     * Get the indexable data array for the model (Meilisearch).
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'organization_id' => $this->organization_id,
            'name' => $this->name,
            'type' => $this->type,
            'url' => $this->url,
            'last_status' => $this->last_status,
            'tags' => $this->tags,
            'notes' => $this->notes,
        ];
    }

    /**
     * Get the name of the index associated with the model.
     */
    public function searchableAs(): string
    {
        return 'monitors';
    }

    /**
     * Determine if the model should be searchable.
     */
    public function shouldBeSearchable(): bool
    {
        // Only index if Meilisearch is configured and available
        return config('scout.driver') === 'meilisearch'
            && !empty(config('scout.meilisearch.host'));
    }
}
