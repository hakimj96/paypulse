<?php

namespace App\Services\MonitorChecker;

use App\Models\Monitor;
use Carbon\Carbon;

class SslChecker implements MonitorCheckerInterface
{
    public function supports(string $type): bool
    {
        return $type === 'ssl';
    }

    public function check(Monitor $monitor): CheckResult
    {
        $startTime = microtime(true);

        try {
            $parsed = parse_url($monitor->url);
            $host = $parsed['host'] ?? $monitor->url;
            $port = $parsed['port'] ?? 443;

            $context = stream_context_create([
                'ssl' => [
                    'capture_peer_cert' => true,
                    'verify_peer' => true,
                    'verify_peer_name' => true,
                ],
            ]);

            $socket = @stream_socket_client(
                "ssl://{$host}:{$port}",
                $errno,
                $errstr,
                $monitor->timeout_seconds,
                STREAM_CLIENT_CONNECT,
                $context
            );

            $responseTime = (int) ((microtime(true) - $startTime) * 1000);

            if (!$socket) {
                return CheckResult::down(
                    errorType: 'ssl_connection_error',
                    errorMessage: $errstr ?: 'Failed to connect',
                    responseTimeMs: $responseTime
                );
            }

            $params = stream_context_get_params($socket);
            fclose($socket);

            if (!isset($params['options']['ssl']['peer_certificate'])) {
                return CheckResult::down(
                    errorType: 'ssl_no_certificate',
                    errorMessage: 'No SSL certificate found',
                    responseTimeMs: $responseTime
                );
            }

            $cert = openssl_x509_parse($params['options']['ssl']['peer_certificate']);

            if (!$cert) {
                return CheckResult::down(
                    errorType: 'ssl_parse_error',
                    errorMessage: 'Failed to parse SSL certificate',
                    responseTimeMs: $responseTime
                );
            }

            $expiresAt = Carbon::createFromTimestamp($cert['validTo_time_t']);
            $issuer = $cert['issuer']['O'] ?? $cert['issuer']['CN'] ?? 'Unknown';
            $daysUntilExpiry = now()->diffInDays($expiresAt, false);

            // Check if expired
            if ($daysUntilExpiry < 0) {
                return CheckResult::down(
                    errorType: 'ssl_expired',
                    errorMessage: "SSL certificate expired {$expiresAt->diffForHumans()}",
                    responseTimeMs: $responseTime
                );
            }

            // Check for critical expiry
            $criticalDays = config('paypulse.thresholds.ssl_expiry.critical', 7);
            if ($daysUntilExpiry <= $criticalDays) {
                return CheckResult::degraded(
                    responseTimeMs: $responseTime,
                    reason: "SSL certificate expires in {$daysUntilExpiry} days",
                    extras: [
                        'ssl_expires' => $expiresAt,
                        'ssl_issuer' => $issuer,
                    ]
                );
            }

            // Check for warning expiry
            $warningDays = config('paypulse.thresholds.ssl_expiry.warning', 30);
            if ($daysUntilExpiry <= $warningDays) {
                return CheckResult::up(
                    responseTimeMs: $responseTime,
                    extras: [
                        'ssl_expires' => $expiresAt,
                        'ssl_issuer' => $issuer,
                        'headers' => [
                            'X-SSL-Warning' => "Certificate expires in {$daysUntilExpiry} days",
                        ],
                    ]
                );
            }

            return CheckResult::up(
                responseTimeMs: $responseTime,
                extras: [
                    'ssl_expires' => $expiresAt,
                    'ssl_issuer' => $issuer,
                ]
            );
        } catch (\Throwable $e) {
            return CheckResult::down(
                errorType: 'ssl_error',
                errorMessage: $e->getMessage(),
                responseTimeMs: (int) ((microtime(true) - $startTime) * 1000)
            );
        }
    }
}
