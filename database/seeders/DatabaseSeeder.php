<?php

namespace Database\Seeders;

use App\Models\AlertChannel;
use App\Models\AlertPolicy;
use App\Models\Monitor;
use App\Models\Organization;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed plans first
        $this->call(PlanSeeder::class);

        // Create a demo organization with test data
        if (app()->environment('local', 'development')) {
            $this->seedDemoData();
        }
    }

    protected function seedDemoData(): void
    {
        $freePlan = Plan::where('slug', 'free')->first();
        $proPlan = Plan::where('slug', 'pro')->first();

        // Create demo organization
        $organization = Organization::create([
            'name' => 'Demo Company',
            'slug' => 'demo-company',
            'plan_id' => $proPlan->id,
            'billing_email' => 'billing@demo.local',
            'timezone' => 'Asia/Kuala_Lumpur',
            'trial_ends_at' => now()->addDays(14),
        ]);

        // Create demo user (owner)
        $owner = User::create([
            'organization_id' => $organization->id,
            'name' => 'Demo User',
            'email' => 'demo@paypulse.local',
            'password' => bcrypt('password'),
            'role' => 'owner',
            'email_verified_at' => now(),
        ]);

        // Create some sample monitors
        $monitors = [
            [
                'name' => 'FPX Gateway',
                'type' => 'http',
                'url' => 'https://httpstat.us/200',
                'method' => 'GET',
                'check_interval_seconds' => 60,
                'regions' => ['my'],
                'expected_status_codes' => [200],
            ],
            [
                'name' => 'E-Wallet API',
                'type' => 'http',
                'url' => 'https://httpstat.us/200?sleep=500',
                'method' => 'GET',
                'check_interval_seconds' => 120,
                'regions' => ['my', 'sg'],
                'expected_status_codes' => [200],
            ],
            [
                'name' => 'Payment Webhook',
                'type' => 'http',
                'url' => 'https://httpstat.us/200',
                'method' => 'POST',
                'check_interval_seconds' => 180,
                'regions' => ['my'],
                'expected_status_codes' => [200, 201],
            ],
        ];

        foreach ($monitors as $monitorData) {
            $monitorData['organization_id'] = $organization->id;
            Monitor::create($monitorData);
        }

        // Create default alert policy
        $alertPolicy = AlertPolicy::create([
            'organization_id' => $organization->id,
            'name' => 'Default Alert Policy',
            'description' => 'Default policy for all monitors',
            'conditions' => [
                'trigger_after_failures' => 2,
                'recovery_after_successes' => 1,
            ],
            'escalation_rules' => null,
            'cooldown_minutes' => 5,
            'is_active' => true,
            'is_default' => true,
        ]);

        // Create sample email alert channel
        AlertChannel::create([
            'organization_id' => $organization->id,
            'name' => 'Admin Email',
            'type' => 'email',
            'config' => [
                'recipients' => ['demo@paypulse.local'],
            ],
            'is_active' => true,
            'is_verified' => true,
            'verified_at' => now(),
        ]);
    }
}
