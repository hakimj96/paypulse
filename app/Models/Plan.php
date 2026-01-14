<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'monitors_limit',
        'check_interval_seconds',
        'retention_days',
        'team_members_limit',
        'status_pages_limit',
        'alert_channels_limit',
        'regions_limit',
        'price_monthly',
        'price_yearly',
        'features',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'monitors_limit' => 'integer',
            'check_interval_seconds' => 'integer',
            'retention_days' => 'integer',
            'team_members_limit' => 'integer',
            'status_pages_limit' => 'integer',
            'alert_channels_limit' => 'integer',
            'regions_limit' => 'integer',
            'price_monthly' => 'decimal:2',
            'price_yearly' => 'decimal:2',
            'features' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function organizations(): HasMany
    {
        return $this->hasMany(Organization::class);
    }

    public function hasFeature(string $feature): bool
    {
        return in_array($feature, $this->features ?? []) ||
               ($this->features[$feature] ?? false) === true;
    }
}
