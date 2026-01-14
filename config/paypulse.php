<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    */
    'name' => env('PAYPULSE_NAME', 'PayPulse'),

    /*
    |--------------------------------------------------------------------------
    | Default Check Settings
    |--------------------------------------------------------------------------
    */
    'defaults' => [
        'timeout_seconds' => env('PAYPULSE_DEFAULT_TIMEOUT', 30),
        'check_interval_seconds' => env('PAYPULSE_DEFAULT_INTERVAL', 300),
        'max_redirects' => 5,
        'verify_ssl' => true,
        'follow_redirects' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Check Thresholds
    |--------------------------------------------------------------------------
    */
    'thresholds' => [
        // Response time thresholds (ms)
        'response_time' => [
            'good' => 200,        // Under this = green
            'acceptable' => 500,  // Under this = yellow, over = red
        ],

        // SSL certificate expiry warnings (days)
        'ssl_expiry' => [
            'warning' => 30,      // Days before showing warning
            'critical' => 7,      // Days before showing critical
        ],

        // Consecutive failures before marking as down
        'failure_threshold' => env('PAYPULSE_FAILURE_THRESHOLD', 2),
    ],

    /*
    |--------------------------------------------------------------------------
    | Check Retry Settings
    |--------------------------------------------------------------------------
    */
    'retry' => [
        'attempts' => env('PAYPULSE_RETRY_ATTEMPTS', 2),
        'delay_ms' => env('PAYPULSE_RETRY_DELAY', 1000),
    ],

    /*
    |--------------------------------------------------------------------------
    | Data Retention
    |--------------------------------------------------------------------------
    */
    'retention' => [
        // Keep detailed check data for this many days (per plan)
        'default_days' => 30,

        // Keep aggregated daily stats for this many days
        'daily_stats_days' => 365,

        // Keep incident data for this many days
        'incidents_days' => 365,
    ],

    /*
    |--------------------------------------------------------------------------
    | Alert Settings
    |--------------------------------------------------------------------------
    */
    'alerts' => [
        // Minimum time between similar alerts (minutes)
        'cooldown_minutes' => env('PAYPULSE_ALERT_COOLDOWN', 5),

        // Max retries for failed alert deliveries
        'max_retries' => 3,

        // Delay between retries (seconds)
        'retry_delay' => 60,
    ],

    /*
    |--------------------------------------------------------------------------
    | Status Page Settings
    |--------------------------------------------------------------------------
    */
    'status_page' => [
        // Default number of days to show in uptime history
        'history_days' => 90,

        // Update interval for status page (seconds)
        'refresh_interval' => 60,
    ],

    /*
    |--------------------------------------------------------------------------
    | HTTP Client Settings
    |--------------------------------------------------------------------------
    */
    'http_client' => [
        // User agent string for monitor requests
        'user_agent' => env('PAYPULSE_USER_AGENT', 'PayPulse/1.0 (+https://paypulse.io)'),

        // Maximum response body size to store (bytes)
        'max_body_size' => 10240, // 10KB

        // Connection timeout (seconds)
        'connect_timeout' => 10,
    ],

    /*
    |--------------------------------------------------------------------------
    | Trial Settings
    |--------------------------------------------------------------------------
    */
    'trial' => [
        'enabled' => env('PAYPULSE_TRIAL_ENABLED', true),
        'days' => env('PAYPULSE_TRIAL_DAYS', 14),
        'plan' => 'pro', // Which plan to give during trial
    ],

];
