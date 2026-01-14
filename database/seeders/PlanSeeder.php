<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'monitors_limit' => 3,
                'check_interval_seconds' => 300, // 5 minutes
                'retention_days' => 7,
                'team_members_limit' => 1,
                'status_pages_limit' => 1,
                'alert_channels_limit' => 2,
                'regions_limit' => 1,
                'price_monthly' => 0.00,
                'price_yearly' => 0.00,
                'features' => [
                    'ssl_monitoring' => true,
                    'email_alerts' => true,
                    'slack_alerts' => false,
                    'telegram_alerts' => false,
                    'webhook_alerts' => false,
                    'api_access' => false,
                    'sla_reports' => false,
                    'custom_domain' => false,
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'monitors_limit' => 10,
                'check_interval_seconds' => 180, // 3 minutes
                'retention_days' => 30,
                'team_members_limit' => 3,
                'status_pages_limit' => 1,
                'alert_channels_limit' => 5,
                'regions_limit' => 2,
                'price_monthly' => 29.00,
                'price_yearly' => 290.00,
                'features' => [
                    'ssl_monitoring' => true,
                    'email_alerts' => true,
                    'slack_alerts' => true,
                    'telegram_alerts' => true,
                    'webhook_alerts' => false,
                    'api_access' => false,
                    'sla_reports' => false,
                    'custom_domain' => false,
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'monitors_limit' => 50,
                'check_interval_seconds' => 60, // 1 minute
                'retention_days' => 90,
                'team_members_limit' => 10,
                'status_pages_limit' => 3,
                'alert_channels_limit' => 10,
                'regions_limit' => 3,
                'price_monthly' => 79.00,
                'price_yearly' => 790.00,
                'features' => [
                    'ssl_monitoring' => true,
                    'email_alerts' => true,
                    'slack_alerts' => true,
                    'telegram_alerts' => true,
                    'webhook_alerts' => true,
                    'api_access' => true,
                    'sla_reports' => false,
                    'custom_domain' => false,
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Business',
                'slug' => 'business',
                'monitors_limit' => 200,
                'check_interval_seconds' => 30, // 30 seconds
                'retention_days' => 180,
                'team_members_limit' => 25,
                'status_pages_limit' => 10,
                'alert_channels_limit' => 25,
                'regions_limit' => 5,
                'price_monthly' => 199.00,
                'price_yearly' => 1990.00,
                'features' => [
                    'ssl_monitoring' => true,
                    'email_alerts' => true,
                    'slack_alerts' => true,
                    'telegram_alerts' => true,
                    'webhook_alerts' => true,
                    'api_access' => true,
                    'sla_reports' => true,
                    'custom_domain' => true,
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'monitors_limit' => 1000,
                'check_interval_seconds' => 10, // 10 seconds
                'retention_days' => 365,
                'team_members_limit' => 100,
                'status_pages_limit' => 50,
                'alert_channels_limit' => 100,
                'regions_limit' => 10,
                'price_monthly' => 499.00,
                'price_yearly' => 4990.00,
                'features' => [
                    'ssl_monitoring' => true,
                    'email_alerts' => true,
                    'slack_alerts' => true,
                    'telegram_alerts' => true,
                    'webhook_alerts' => true,
                    'api_access' => true,
                    'sla_reports' => true,
                    'custom_domain' => true,
                    'dedicated_support' => true,
                    'on_premise' => true,
                ],
                'is_active' => true,
            ],
        ];

        foreach ($plans as $planData) {
            Plan::updateOrCreate(
                ['slug' => $planData['slug']],
                $planData
            );
        }
    }
}
