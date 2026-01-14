<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class StatusPage extends Model
{
    protected $fillable = [
        'uuid',
        'organization_id',
        'name',
        'slug',
        'custom_domain',
        'logo_url',
        'favicon_url',
        'header_text',
        'footer_text',
        'custom_css',
        'theme_config',
        'is_public',
        'password_hash',
        'allow_subscriptions',
        'show_uptime_history',
        'history_days',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'theme_config' => 'array',
            'is_public' => 'boolean',
            'allow_subscriptions' => 'boolean',
            'show_uptime_history' => 'boolean',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (StatusPage $page) {
            if (empty($page->uuid)) {
                $page->uuid = Str::uuid();
            }
            if (empty($page->slug)) {
                $page->slug = Str::slug($page->name);
            }
        });
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function components(): HasMany
    {
        return $this->hasMany(StatusPageComponent::class)->orderBy('sort_order');
    }

    public function subscribers(): HasMany
    {
        return $this->hasMany(StatusPageSubscriber::class);
    }

    public function verifiedSubscribers(): HasMany
    {
        return $this->subscribers()->whereNotNull('verified_at')->whereNull('unsubscribed_at');
    }

    public function isPasswordProtected(): bool
    {
        return !empty($this->password_hash);
    }

    public function checkPassword(string $password): bool
    {
        return password_verify($password, $this->password_hash);
    }

    public function setPassword(string $password): void
    {
        $this->update(['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
    }

    public function removePassword(): void
    {
        $this->update(['password_hash' => null]);
    }

    public function getOverallStatus(): string
    {
        $monitors = $this->components()
            ->whereNotNull('monitor_id')
            ->with('monitor')
            ->get()
            ->pluck('monitor')
            ->filter();

        if ($monitors->isEmpty()) {
            return 'unknown';
        }

        if ($monitors->contains(fn ($m) => $m->last_status === 'down')) {
            return 'down';
        }

        if ($monitors->contains(fn ($m) => $m->last_status === 'degraded')) {
            return 'degraded';
        }

        if ($monitors->every(fn ($m) => $m->last_status === 'up')) {
            return 'up';
        }

        return 'unknown';
    }

    public function getUrl(): string
    {
        if ($this->custom_domain) {
            return 'https://' . $this->custom_domain;
        }

        return config('app.url') . '/status/' . $this->slug;
    }
}
