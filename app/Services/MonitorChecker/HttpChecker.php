<?php

namespace App\Services\MonitorChecker;

use App\Models\Monitor;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\TooManyRedirectsException;
use GuzzleHttp\TransferStats;

class HttpChecker implements MonitorCheckerInterface
{
    protected Client $client;
    protected array $timings = [];
    protected ?TransferStats $stats = null;

    public function __construct()
    {
        $this->client = new Client([
            'http_errors' => false,
        ]);
    }

    public function supports(string $type): bool
    {
        return $type === 'http';
    }

    public function check(Monitor $monitor): CheckResult
    {
        $this->timings = [];
        $this->stats = null;

        $startTime = microtime(true);

        try {
            $response = $this->makeRequest($monitor);
            $responseTime = (int) ((microtime(true) - $startTime) * 1000);

            $statusCode = $response->getStatusCode();
            $headers = $response->getHeaders();
            $body = $this->getBodyPreview($response);

            // Gather SSL info if HTTPS
            $sslInfo = $this->getSslInfo($monitor);

            // Check assertions
            $assertionsResult = $this->checkAssertions($monitor, $statusCode, $headers, $body, $responseTime);

            // Determine status
            if (!$this->isSuccessStatusCode($monitor, $statusCode)) {
                return CheckResult::down(
                    errorType: 'http_error',
                    errorMessage: "HTTP {$statusCode} response",
                    statusCode: $statusCode,
                    responseTimeMs: $responseTime
                );
            }

            if (!$assertionsResult['passed']) {
                return CheckResult::degraded(
                    responseTimeMs: $responseTime,
                    reason: $assertionsResult['message'],
                    statusCode: $statusCode,
                    extras: [
                        'headers' => $headers,
                        'body' => $body,
                        'assertions_passed' => false,
                        'assertions_results' => $assertionsResult['results'],
                    ]
                );
            }

            // Check for degraded performance
            $threshold = config('paypulse.thresholds.response_time.acceptable', 500);
            if ($responseTime > $threshold) {
                return CheckResult::degraded(
                    responseTimeMs: $responseTime,
                    reason: "Response time {$responseTime}ms exceeds threshold {$threshold}ms",
                    statusCode: $statusCode,
                    extras: [
                        'headers' => $headers,
                        'body' => $body,
                        'assertions_passed' => true,
                        'assertions_results' => $assertionsResult['results'],
                    ]
                );
            }

            return CheckResult::up(
                responseTimeMs: $responseTime,
                statusCode: $statusCode,
                timings: $this->timings,
                extras: [
                    'headers' => $headers,
                    'body' => $body,
                    'size' => strlen($response->getBody()),
                    'ssl_expires' => $sslInfo['expires'] ?? null,
                    'ssl_issuer' => $sslInfo['issuer'] ?? null,
                    'assertions_passed' => true,
                    'assertions_results' => $assertionsResult['results'],
                ]
            );
        } catch (ConnectException $e) {
            return CheckResult::down(
                errorType: 'connection_error',
                errorMessage: $e->getMessage(),
                responseTimeMs: (int) ((microtime(true) - $startTime) * 1000)
            );
        } catch (TooManyRedirectsException $e) {
            return CheckResult::down(
                errorType: 'too_many_redirects',
                errorMessage: 'Too many redirects',
                responseTimeMs: (int) ((microtime(true) - $startTime) * 1000)
            );
        } catch (RequestException $e) {
            $statusCode = $e->hasResponse() ? $e->getResponse()->getStatusCode() : null;
            return CheckResult::down(
                errorType: 'request_error',
                errorMessage: $e->getMessage(),
                statusCode: $statusCode,
                responseTimeMs: (int) ((microtime(true) - $startTime) * 1000)
            );
        } catch (\Throwable $e) {
            return CheckResult::down(
                errorType: 'unknown_error',
                errorMessage: $e->getMessage(),
                responseTimeMs: (int) ((microtime(true) - $startTime) * 1000)
            );
        }
    }

    protected function makeRequest(Monitor $monitor): \Psr\Http\Message\ResponseInterface
    {
        $options = [
            'timeout' => $monitor->timeout_seconds,
            'connect_timeout' => config('paypulse.http_client.connect_timeout', 10),
            'verify' => $monitor->verify_ssl,
            'allow_redirects' => $monitor->follow_redirects ? [
                'max' => $monitor->max_redirects,
                'strict' => false,
                'referer' => true,
                'track_redirects' => true,
            ] : false,
            'headers' => array_merge(
                ['User-Agent' => config('paypulse.http_client.user_agent')],
                $monitor->headers ?? []
            ),
            'on_stats' => function (TransferStats $stats) {
                $this->stats = $stats;
                $this->extractTimings($stats);
            },
        ];

        // Add authentication
        $options = $this->addAuthentication($monitor, $options);

        // Add body for POST/PUT/PATCH
        if (in_array($monitor->method, ['POST', 'PUT', 'PATCH']) && $monitor->body) {
            $options = $this->addBody($monitor, $options);
        }

        return $this->client->request($monitor->method, $monitor->url, $options);
    }

    protected function addAuthentication(Monitor $monitor, array $options): array
    {
        if ($monitor->auth_type === 'none' || !$monitor->auth_config) {
            return $options;
        }

        switch ($monitor->auth_type) {
            case 'basic':
                $options['auth'] = [
                    $monitor->auth_config['username'] ?? '',
                    $monitor->auth_config['password'] ?? '',
                ];
                break;

            case 'bearer':
                $options['headers']['Authorization'] = 'Bearer ' . ($monitor->auth_config['token'] ?? '');
                break;

            case 'api_key':
                $headerName = $monitor->auth_config['header'] ?? 'X-API-Key';
                $options['headers'][$headerName] = $monitor->auth_config['key'] ?? '';
                break;
        }

        return $options;
    }

    protected function addBody(Monitor $monitor, array $options): array
    {
        switch ($monitor->body_type) {
            case 'json':
                $options['json'] = json_decode($monitor->body, true) ?? [];
                break;

            case 'form':
                parse_str($monitor->body, $formData);
                $options['form_params'] = $formData;
                break;

            case 'raw':
                $options['body'] = $monitor->body;
                break;
        }

        return $options;
    }

    protected function extractTimings(TransferStats $stats): void
    {
        $info = $stats->getHandlerStats();

        if (isset($info['namelookup_time'])) {
            $this->timings['dns'] = (int) ($info['namelookup_time'] * 1000);
        }

        if (isset($info['connect_time'])) {
            $this->timings['connect'] = (int) ($info['connect_time'] * 1000);
        }

        if (isset($info['appconnect_time'])) {
            $this->timings['tls'] = (int) ($info['appconnect_time'] * 1000);
        }

        if (isset($info['starttransfer_time'])) {
            $this->timings['ttfb'] = (int) ($info['starttransfer_time'] * 1000);
        }

        if (isset($info['total_time'], $info['starttransfer_time'])) {
            $this->timings['download'] = (int) (($info['total_time'] - $info['starttransfer_time']) * 1000);
        }
    }

    protected function getBodyPreview(\Psr\Http\Message\ResponseInterface $response): ?string
    {
        $maxSize = config('paypulse.http_client.max_body_size', 10240);
        $body = $response->getBody();

        if ($body->getSize() > $maxSize) {
            return $body->read($maxSize);
        }

        return $body->getContents();
    }

    protected function getSslInfo(Monitor $monitor): array
    {
        if (!str_starts_with($monitor->url, 'https://') || !$this->stats) {
            return [];
        }

        $info = $this->stats->getHandlerStats();

        $result = [];

        if (isset($info['certinfo'][0])) {
            $cert = $info['certinfo'][0];

            if (isset($cert['Expire date'])) {
                $result['expires'] = Carbon::parse($cert['Expire date']);
            }

            if (isset($cert['Issuer'])) {
                $result['issuer'] = $cert['Issuer'];
            }
        }

        return $result;
    }

    protected function isSuccessStatusCode(Monitor $monitor, int $statusCode): bool
    {
        $expectedCodes = $monitor->expected_status_codes ?? [200, 201, 204];
        return in_array($statusCode, $expectedCodes);
    }

    protected function checkAssertions(Monitor $monitor, int $statusCode, array $headers, ?string $body, int $responseTime): array
    {
        $assertions = $monitor->assertions;

        if ($assertions->isEmpty()) {
            return ['passed' => true, 'results' => [], 'message' => null];
        }

        $results = [];
        $allPassed = true;
        $failedMessage = null;

        // Create a temporary check object for assertion evaluation
        $tempCheck = new \App\Models\MonitorCheck([
            'status_code' => $statusCode,
            'response_headers' => $headers,
            'response_body_preview' => $body,
            'response_time_ms' => $responseTime,
        ]);

        foreach ($assertions as $assertion) {
            $passed = $assertion->evaluate($tempCheck);
            $results[] = [
                'type' => $assertion->type,
                'operator' => $assertion->operator,
                'target' => $assertion->target,
                'value' => $assertion->value,
                'passed' => $passed,
            ];

            if (!$passed) {
                $allPassed = false;
                if (!$failedMessage) {
                    $failedMessage = "Assertion failed: {$assertion->type} {$assertion->operator}";
                }
            }
        }

        return [
            'passed' => $allPassed,
            'results' => $results,
            'message' => $failedMessage,
        ];
    }
}
