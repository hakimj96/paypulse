<?php

namespace App\Services\MonitorChecker;

use Carbon\Carbon;

class CheckResult
{
    public function __construct(
        public readonly string $status, // 'up', 'down', 'degraded'
        public readonly ?int $responseTimeMs = null,
        public readonly ?int $statusCode = null,
        public readonly ?int $dnsTimeMs = null,
        public readonly ?int $connectTimeMs = null,
        public readonly ?int $tlsTimeMs = null,
        public readonly ?int $ttfbMs = null,
        public readonly ?int $downloadTimeMs = null,
        public readonly ?int $responseSizeBytes = null,
        public readonly ?array $responseHeaders = null,
        public readonly ?string $responseBodyPreview = null,
        public readonly ?string $errorType = null,
        public readonly ?string $errorMessage = null,
        public readonly ?Carbon $sslExpiresAt = null,
        public readonly ?string $sslIssuer = null,
        public readonly ?bool $assertionsPassed = null,
        public readonly ?array $assertionsResults = null,
    ) {}

    public static function up(
        int $responseTimeMs,
        ?int $statusCode = null,
        array $timings = [],
        array $extras = []
    ): self {
        return new self(
            status: 'up',
            responseTimeMs: $responseTimeMs,
            statusCode: $statusCode,
            dnsTimeMs: $timings['dns'] ?? null,
            connectTimeMs: $timings['connect'] ?? null,
            tlsTimeMs: $timings['tls'] ?? null,
            ttfbMs: $timings['ttfb'] ?? null,
            downloadTimeMs: $timings['download'] ?? null,
            responseSizeBytes: $extras['size'] ?? null,
            responseHeaders: $extras['headers'] ?? null,
            responseBodyPreview: $extras['body'] ?? null,
            sslExpiresAt: $extras['ssl_expires'] ?? null,
            sslIssuer: $extras['ssl_issuer'] ?? null,
            assertionsPassed: $extras['assertions_passed'] ?? null,
            assertionsResults: $extras['assertions_results'] ?? null,
        );
    }

    public static function down(
        string $errorType,
        string $errorMessage,
        ?int $statusCode = null,
        ?int $responseTimeMs = null
    ): self {
        return new self(
            status: 'down',
            responseTimeMs: $responseTimeMs,
            statusCode: $statusCode,
            errorType: $errorType,
            errorMessage: $errorMessage,
        );
    }

    public static function degraded(
        int $responseTimeMs,
        string $reason,
        ?int $statusCode = null,
        array $extras = []
    ): self {
        return new self(
            status: 'degraded',
            responseTimeMs: $responseTimeMs,
            statusCode: $statusCode,
            errorType: 'degraded',
            errorMessage: $reason,
            responseSizeBytes: $extras['size'] ?? null,
            responseHeaders: $extras['headers'] ?? null,
            responseBodyPreview: $extras['body'] ?? null,
            assertionsPassed: $extras['assertions_passed'] ?? null,
            assertionsResults: $extras['assertions_results'] ?? null,
        );
    }

    public function isUp(): bool
    {
        return $this->status === 'up';
    }

    public function isDown(): bool
    {
        return $this->status === 'down';
    }

    public function isDegraded(): bool
    {
        return $this->status === 'degraded';
    }

    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'response_time_ms' => $this->responseTimeMs,
            'status_code' => $this->statusCode,
            'dns_time_ms' => $this->dnsTimeMs,
            'connect_time_ms' => $this->connectTimeMs,
            'tls_time_ms' => $this->tlsTimeMs,
            'ttfb_ms' => $this->ttfbMs,
            'download_time_ms' => $this->downloadTimeMs,
            'response_size_bytes' => $this->responseSizeBytes,
            'response_headers' => $this->responseHeaders,
            'response_body_preview' => $this->responseBodyPreview,
            'error_type' => $this->errorType,
            'error_message' => $this->errorMessage,
            'ssl_expires_at' => $this->sslExpiresAt,
            'ssl_issuer' => $this->sslIssuer,
            'assertions_passed' => $this->assertionsPassed,
            'assertions_results' => $this->assertionsResults,
        ];
    }
}
