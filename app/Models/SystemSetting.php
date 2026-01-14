<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SystemSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

    /**
     * Get a setting value by key
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = Cache::remember("setting.{$key}", 3600, function () use ($key) {
            return static::where('key', $key)->first();
        });

        if (!$setting) {
            return $default;
        }

        return $setting->getTypedValue() ?? $default;
    }

    /**
     * Set a setting value by key
     */
    public static function set(string $key, mixed $value, ?string $type = null, ?string $group = null): void
    {
        $setting = static::updateOrCreate(
            ['key' => $key],
            [
                'value' => is_array($value) ? $value : ['value' => $value],
                'type' => $type ?? 'string',
                'group' => $group,
            ]
        );

        Cache::forget("setting.{$key}");
        Cache::forget('settings.all');
    }

    /**
     * Get all settings grouped
     */
    public static function getAllGrouped(): array
    {
        return Cache::remember('settings.all', 3600, function () {
            return static::all()->groupBy('group')->toArray();
        });
    }

    /**
     * Get the typed value based on the setting type
     */
    public function getTypedValue(): mixed
    {
        $rawValue = $this->value['value'] ?? $this->value;

        return match ($this->type) {
            'boolean' => filter_var($rawValue, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $rawValue,
            'float' => (float) $rawValue,
            'array', 'json' => is_array($rawValue) ? $rawValue : json_decode($rawValue, true),
            default => $rawValue,
        };
    }

    /**
     * Clear all settings cache
     */
    public static function clearCache(): void
    {
        $settings = static::pluck('key');
        foreach ($settings as $key) {
            Cache::forget("setting.{$key}");
        }
        Cache::forget('settings.all');
    }
}
