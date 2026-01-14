<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class StatusPageSubscriber extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'status_page_id',
        'email',
        'phone',
        'webhook_url',
        'channels',
        'verification_token',
        'verified_at',
        'unsubscribed_at',
    ];

    protected function casts(): array
    {
        return [
            'channels' => 'array',
            'verified_at' => 'datetime',
            'unsubscribed_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (StatusPageSubscriber $subscriber) {
            if (empty($subscriber->verification_token)) {
                $subscriber->verification_token = Str::random(64);
            }
        });
    }

    public function statusPage(): BelongsTo
    {
        return $this->belongsTo(StatusPage::class);
    }

    public function isVerified(): bool
    {
        return $this->verified_at !== null;
    }

    public function isUnsubscribed(): bool
    {
        return $this->unsubscribed_at !== null;
    }

    public function verify(): void
    {
        $this->update([
            'verified_at' => now(),
            'verification_token' => null,
        ]);
    }

    public function unsubscribe(): void
    {
        $this->update(['unsubscribed_at' => now()]);
    }

    public function resubscribe(): void
    {
        $this->update(['unsubscribed_at' => null]);
    }

    public function wantsChannel(string $channel): bool
    {
        return in_array($channel, $this->channels ?? ['email']);
    }
}
