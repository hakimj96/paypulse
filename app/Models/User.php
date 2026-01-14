<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'uuid',
        'organization_id',
        'name',
        'email',
        'password',
        'role',
        'avatar_url',
        'phone',
        'email_verified_at',
        'last_login_at',
        'last_login_ip',
        'settings',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'settings' => 'array',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (User $user) {
            if (empty($user->uuid)) {
                $user->uuid = Str::uuid();
            }
        });
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function apiTokens(): HasMany
    {
        return $this->hasMany(UserApiToken::class);
    }

    public function incidentUpdates(): HasMany
    {
        return $this->hasMany(IncidentUpdate::class);
    }

    public function acknowledgedIncidents(): HasMany
    {
        return $this->hasMany(Incident::class, 'acknowledged_by');
    }

    public function createdMaintenanceWindows(): HasMany
    {
        return $this->hasMany(MaintenanceWindow::class, 'created_by');
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['owner', 'admin']);
    }

    public function isMember(): bool
    {
        return in_array($this->role, ['owner', 'admin', 'member']);
    }

    public function isViewer(): bool
    {
        return $this->role === 'viewer';
    }

    public function canManageMonitors(): bool
    {
        return $this->isMember();
    }

    public function canManageTeam(): bool
    {
        return $this->isAdmin();
    }

    public function canManageBilling(): bool
    {
        return $this->isOwner();
    }
}
