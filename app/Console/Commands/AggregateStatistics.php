<?php

namespace App\Console\Commands;

use App\Jobs\CalculateDailyStats;
use App\Models\Monitor;
use Illuminate\Console\Command;

class AggregateStatistics extends Command
{
    protected $signature = 'stats:aggregate
                            {--date= : Date to aggregate (defaults to yesterday)}
                            {--monitor= : Aggregate for specific monitor ID or UUID}';

    protected $description = 'Aggregate daily statistics for monitors';

    public function handle(): int
    {
        $date = $this->option('date') ?? now()->subDay()->toDateString();

        $this->info("Aggregating statistics for {$date}...");

        $query = Monitor::query();

        if ($monitorId = $this->option('monitor')) {
            $query->where(function ($q) use ($monitorId) {
                $q->where('id', $monitorId)->orWhere('uuid', $monitorId);
            });
        }

        $monitors = $query->get();

        if ($monitors->isEmpty()) {
            $this->warn('No monitors found.');
            return self::SUCCESS;
        }

        $this->info("Processing {$monitors->count()} monitor(s)...");

        foreach ($monitors as $monitor) {
            // Aggregate for 'all' regions combined
            CalculateDailyStats::dispatch($monitor, $date, 'all');

            // Aggregate per region
            foreach ($monitor->regions ?? ['my'] as $region) {
                CalculateDailyStats::dispatch($monitor, $date, $region);
            }

            $this->line(" - Dispatched: {$monitor->name}");
        }

        $this->info('Done!');

        return self::SUCCESS;
    }
}
