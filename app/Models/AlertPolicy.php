<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AlertPolicy extends Model
{
    protected $fillable = [
        'organization_id',
        'name',
        'description',
        'conditions',
        'escalation_rules',
        'cooldown_minutes',
        'is_active',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'conditions' => 'array',
            'escalation_rules' => 'array',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function channels(): BelongsToMany
    {
        return $this->belongsToMany(AlertChannel::class, 'alert_policy_channels')
            ->withPivot('delay_minutes', 'sort_order')
            ->orderBy('alert_policy_channels.sort_order');
    }

    public function monitors(): BelongsToMany
    {
        return $this->belongsToMany(Monitor::class, 'monitor_alert_policies');
    }

    public function getActiveChannels(): \Illuminate\Support\Collection
    {
        return $this->channels->filter(fn ($channel) => $channel->is_active && $channel->is_verified);
    }
}
