<?php

namespace App\Console\Commands;

use App\Models\MonitorCheck;
use App\Models\MonitorMetric;
use App\Models\Organization;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PurgeOldData extends Command
{
    protected $signature = 'data:purge
                            {--dry-run : Show what would be deleted without actually deleting}';

    protected $description = 'Purge old monitoring data based on plan retention settings';

    public function handle(): int
    {
        $this->info('Starting data purge...');

        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->warn('DRY RUN - No data will be deleted');
        }

        $organizations = Organization::with('plan')->get();

        foreach ($organizations as $organization) {
            $retentionDays = $organization->plan->retention_days ?? config('paypulse.retention.default_days');
            $cutoffDate = now()->subDays($retentionDays);

            $this->info("Processing: {$organization->name} (retention: {$retentionDays} days)");

            // Get monitor IDs for this organization
            $monitorIds = $organization->monitors()->pluck('id');

            if ($monitorIds->isEmpty()) {
                $this->line(' - No monitors found');
                continue;
            }

            // Count records to delete
            $checksCount = MonitorCheck::whereIn('monitor_id', $monitorIds)
                ->where('checked_at', '<', $cutoffDate)
                ->count();

            $metricsCount = MonitorMetric::whereIn('monitor_id', $monitorIds)
                ->where('checked_at', '<', $cutoffDate)
                ->count();

            $this->line(" - Checks to delete: {$checksCount}");
            $this->line(" - Metrics to delete: {$metricsCount}");

            if (!$dryRun) {
                // Delete in batches to avoid memory issues
                MonitorCheck::whereIn('monitor_id', $monitorIds)
                    ->where('checked_at', '<', $cutoffDate)
                    ->delete();

                MonitorMetric::whereIn('monitor_id', $monitorIds)
                    ->where('checked_at', '<', $cutoffDate)
                    ->delete();

                $this->info(" - Deleted successfully");
            }
        }

        // Purge old alert history
        $alertHistoryDays = config('paypulse.retention.incidents_days', 365);
        $alertCutoff = now()->subDays($alertHistoryDays);

        $alertHistoryCount = DB::table('alert_history')
            ->where('created_at', '<', $alertCutoff)
            ->count();

        $this->info("Alert history to delete: {$alertHistoryCount}");

        if (!$dryRun && $alertHistoryCount > 0) {
            DB::table('alert_history')
                ->where('created_at', '<', $alertCutoff)
                ->delete();
            $this->info(" - Deleted successfully");
        }

        $this->info('Data purge complete!');

        return self::SUCCESS;
    }
}
