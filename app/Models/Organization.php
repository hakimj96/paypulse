<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Organization extends Model
{
    protected $fillable = [
        'uuid',
        'name',
        'slug',
        'plan_id',
        'billing_email',
        'timezone',
        'settings',
        'trial_ends_at',
    ];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
            'trial_ends_at' => 'datetime',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Organization $organization) {
            if (empty($organization->uuid)) {
                $organization->uuid = Str::uuid();
            }
            if (empty($organization->slug)) {
                $organization->slug = Str::slug($organization->name);
            }
        });
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function monitors(): HasMany
    {
        return $this->hasMany(Monitor::class);
    }

    public function alertChannels(): HasMany
    {
        return $this->hasMany(AlertChannel::class);
    }

    public function alertPolicies(): HasMany
    {
        return $this->hasMany(AlertPolicy::class);
    }

    public function statusPages(): HasMany
    {
        return $this->hasMany(StatusPage::class);
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }

    public function maintenanceWindows(): HasMany
    {
        return $this->hasMany(MaintenanceWindow::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function owner(): ?User
    {
        return $this->users()->where('role', 'owner')->first();
    }

    public function isOnTrial(): bool
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

    public function canAddMonitor(): bool
    {
        return $this->monitors()->count() < $this->plan->monitors_limit;
    }

    public function canAddTeamMember(): bool
    {
        return $this->users()->count() < $this->plan->team_members_limit;
    }

    public function canAddAlertChannel(): bool
    {
        return $this->alertChannels()->count() < $this->plan->alert_channels_limit;
    }

    public function canAddStatusPage(): bool
    {
        return $this->statusPages()->count() < $this->plan->status_pages_limit;
    }
}
