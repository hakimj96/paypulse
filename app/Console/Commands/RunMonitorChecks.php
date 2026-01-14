<?php

namespace App\Console\Commands;

use App\Jobs\ExecuteMonitorCheck;
use App\Models\Monitor;
use Illuminate\Console\Command;

class RunMonitorChecks extends Command
{
    protected $signature = 'monitors:check
                            {--monitor= : Check a specific monitor by ID or UUID}
                            {--region=* : Only check specific regions}
                            {--force : Force check even if not due}';

    protected $description = 'Dispatch monitor check jobs for monitors that need checking';

    public function handle(): int
    {
        $this->info('Starting monitor check dispatch...');

        $query = Monitor::query();

        // Specific monitor
        if ($monitorId = $this->option('monitor')) {
            $query->where(function ($q) use ($monitorId) {
                $q->where('id', $monitorId)->orWhere('uuid', $monitorId);
            });
        } else {
            // Only get monitors that need checking (unless forced)
            if (!$this->option('force')) {
                $query->needsCheck();
            } else {
                $query->active();
            }
        }

        $monitors = $query->get();

        if ($monitors->isEmpty()) {
            $this->info('No monitors need checking at this time.');
            return self::SUCCESS;
        }

        $this->info("Found {$monitors->count()} monitor(s) to check.");

        $dispatched = 0;
        $regions = $this->option('region');

        foreach ($monitors as $monitor) {
            $monitorRegions = empty($regions)
                ? ($monitor->regions ?? ['my'])
                : array_intersect($regions, $monitor->regions ?? ['my']);

            foreach ($monitorRegions as $region) {
                ExecuteMonitorCheck::dispatch($monitor, $region);
                $dispatched++;

                $this->line(" - Dispatched: {$monitor->name} ({$region})");
            }
        }

        $this->info("Dispatched {$dispatched} check job(s).");

        return self::SUCCESS;
    }
}
