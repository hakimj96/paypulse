<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SystemSettingController extends Controller
{
    /**
     * Default settings configuration
     */
    protected array $defaultSettings = [
        'general' => [
            'app_name' => [
                'label' => 'Application Name',
                'type' => 'string',
                'default' => 'PayPulse',
                'description' => 'The name displayed throughout the application',
            ],
            'support_email' => [
                'label' => 'Support Email',
                'type' => 'string',
                'default' => 'support@paypulse.my',
                'description' => 'Email address for support inquiries',
            ],
            'maintenance_mode' => [
                'label' => 'Maintenance Mode',
                'type' => 'boolean',
                'default' => false,
                'description' => 'Enable maintenance mode to block user access temporarily',
            ],
        ],
        'monitoring' => [
            'default_check_interval' => [
                'label' => 'Default Check Interval (seconds)',
                'type' => 'integer',
                'default' => 60,
                'description' => 'Default interval for new monitors',
            ],
            'max_concurrent_checks' => [
                'label' => 'Max Concurrent Checks',
                'type' => 'integer',
                'default' => 100,
                'description' => 'Maximum number of concurrent monitor checks',
            ],
            'check_timeout' => [
                'label' => 'Check Timeout (seconds)',
                'type' => 'integer',
                'default' => 30,
                'description' => 'Timeout for each monitor check request',
            ],
            'retention_days' => [
                'label' => 'Data Retention (days)',
                'type' => 'integer',
                'default' => 90,
                'description' => 'How long to keep detailed check data',
            ],
        ],
        'alerts' => [
            'alert_throttle_minutes' => [
                'label' => 'Alert Throttle (minutes)',
                'type' => 'integer',
                'default' => 5,
                'description' => 'Minimum time between repeated alerts for the same incident',
            ],
            'max_alerts_per_hour' => [
                'label' => 'Max Alerts Per Hour',
                'type' => 'integer',
                'default' => 20,
                'description' => 'Maximum alerts per channel per hour',
            ],
            'email_from_name' => [
                'label' => 'Email From Name',
                'type' => 'string',
                'default' => 'PayPulse Alerts',
                'description' => 'Name used in alert email sender',
            ],
            'email_from_address' => [
                'label' => 'Email From Address',
                'type' => 'string',
                'default' => 'alerts@paypulse.my',
                'description' => 'Email address used for alert notifications',
            ],
        ],
        'limits' => [
            'free_plan_monitors' => [
                'label' => 'Free Plan Monitor Limit',
                'type' => 'integer',
                'default' => 5,
                'description' => 'Maximum monitors for free plan organizations',
            ],
            'free_plan_check_interval' => [
                'label' => 'Free Plan Min Interval (seconds)',
                'type' => 'integer',
                'default' => 300,
                'description' => 'Minimum check interval for free plan',
            ],
            'max_status_page_components' => [
                'label' => 'Max Status Page Components',
                'type' => 'integer',
                'default' => 50,
                'description' => 'Maximum components per status page',
            ],
        ],
        'security' => [
            'login_attempts_limit' => [
                'label' => 'Login Attempts Limit',
                'type' => 'integer',
                'default' => 5,
                'description' => 'Max failed login attempts before lockout',
            ],
            'lockout_duration' => [
                'label' => 'Lockout Duration (minutes)',
                'type' => 'integer',
                'default' => 15,
                'description' => 'Account lockout duration after failed attempts',
            ],
            'api_rate_limit' => [
                'label' => 'API Rate Limit (per minute)',
                'type' => 'integer',
                'default' => 60,
                'description' => 'API requests allowed per minute per user',
            ],
            'require_email_verification' => [
                'label' => 'Require Email Verification',
                'type' => 'boolean',
                'default' => true,
                'description' => 'Require users to verify email before access',
            ],
        ],
    ];

    public function index(): View
    {
        $settings = [];

        foreach ($this->defaultSettings as $group => $groupSettings) {
            $settings[$group] = [];
            foreach ($groupSettings as $key => $config) {
                $dbSetting = SystemSetting::where('key', $key)->first();
                $settings[$group][$key] = [
                    'label' => $config['label'],
                    'type' => $config['type'],
                    'description' => $config['description'],
                    'value' => $dbSetting ? $dbSetting->getTypedValue() : $config['default'],
                    'default' => $config['default'],
                ];
            }
        }

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
        ]);

        foreach ($validated['settings'] as $key => $value) {
            // Find the setting config
            $config = null;
            $group = null;
            foreach ($this->defaultSettings as $grp => $groupSettings) {
                if (isset($groupSettings[$key])) {
                    $config = $groupSettings[$key];
                    $group = $grp;
                    break;
                }
            }

            if (!$config) {
                continue;
            }

            // Handle boolean checkboxes (unchecked = not present in request)
            if ($config['type'] === 'boolean') {
                $value = $request->has("settings.{$key}");
            }

            SystemSetting::set($key, $value, $config['type'], $group);
        }

        // Handle boolean fields that might not be in the request (unchecked)
        foreach ($this->defaultSettings as $group => $groupSettings) {
            foreach ($groupSettings as $key => $config) {
                if ($config['type'] === 'boolean' && !$request->has("settings.{$key}")) {
                    SystemSetting::set($key, false, 'boolean', $group);
                }
            }
        }

        SystemSetting::clearCache();

        return back()->with('success', 'Settings updated successfully.');
    }

    public function clearCache(): RedirectResponse
    {
        SystemSetting::clearCache();

        return back()->with('success', 'Settings cache cleared.');
    }
}
