<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonitorAssertion extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'monitor_id',
        'type',
        'operator',
        'target',
        'value',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function monitor(): BelongsTo
    {
        return $this->belongsTo(Monitor::class);
    }

    public function evaluate(MonitorCheck $check): bool
    {
        return match ($this->type) {
            'status_code' => $this->evaluateStatusCode($check),
            'response_time' => $this->evaluateResponseTime($check),
            'header' => $this->evaluateHeader($check),
            'body_contains' => $this->evaluateBodyContains($check),
            'body_json' => $this->evaluateBodyJson($check),
            'body_regex' => $this->evaluateBodyRegex($check),
            default => false,
        };
    }

    protected function evaluateStatusCode(MonitorCheck $check): bool
    {
        $actual = $check->status_code;
        $expected = (int) $this->value;

        return match ($this->operator) {
            'equals' => $actual === $expected,
            'not_equals' => $actual !== $expected,
            'greater_than' => $actual > $expected,
            'less_than' => $actual < $expected,
            default => false,
        };
    }

    protected function evaluateResponseTime(MonitorCheck $check): bool
    {
        $actual = $check->response_time_ms;
        $expected = (int) $this->value;

        return match ($this->operator) {
            'less_than' => $actual < $expected,
            'greater_than' => $actual > $expected,
            default => false,
        };
    }

    protected function evaluateHeader(MonitorCheck $check): bool
    {
        $headers = $check->response_headers ?? [];
        $headerName = strtolower($this->target);
        $headerValue = null;

        foreach ($headers as $name => $values) {
            if (strtolower($name) === $headerName) {
                $headerValue = is_array($values) ? implode(', ', $values) : $values;
                break;
            }
        }

        return match ($this->operator) {
            'exists' => $headerValue !== null,
            'equals' => $headerValue === $this->value,
            'not_equals' => $headerValue !== $this->value,
            'contains' => $headerValue && str_contains($headerValue, $this->value),
            'not_contains' => $headerValue && !str_contains($headerValue, $this->value),
            default => false,
        };
    }

    protected function evaluateBodyContains(MonitorCheck $check): bool
    {
        $body = $check->response_body_preview ?? '';

        return match ($this->operator) {
            'contains' => str_contains($body, $this->value),
            'not_contains' => !str_contains($body, $this->value),
            default => false,
        };
    }

    protected function evaluateBodyJson(MonitorCheck $check): bool
    {
        $body = $check->response_body_preview ?? '';
        $data = json_decode($body, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return false;
        }

        $actual = data_get($data, $this->target);

        return match ($this->operator) {
            'exists' => $actual !== null,
            'equals' => (string) $actual === $this->value,
            'not_equals' => (string) $actual !== $this->value,
            'contains' => is_string($actual) && str_contains($actual, $this->value),
            default => false,
        };
    }

    protected function evaluateBodyRegex(MonitorCheck $check): bool
    {
        $body = $check->response_body_preview ?? '';

        if ($this->operator !== 'matches') {
            return false;
        }

        return (bool) preg_match($this->value, $body);
    }
}
