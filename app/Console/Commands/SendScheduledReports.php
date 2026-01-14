<?php

namespace App\Console\Commands;

use App\Jobs\SendScheduledReport;
use App\Models\ScheduledReport;
use Illuminate\Console\Command;

class SendScheduledReports extends Command
{
    protected $signature = 'reports:send';

    protected $description = 'Process and send all due scheduled reports';

    public function handle(): int
    {
        $dueReports = ScheduledReport::due()->get();

        if ($dueReports->isEmpty()) {
            $this->info('No scheduled reports due at this time.');
            return self::SUCCESS;
        }

        $this->info("Found {$dueReports->count()} report(s) to send.");

        foreach ($dueReports as $report) {
            $this->info("Dispatching report: {$report->name}");
            SendScheduledReport::dispatch($report);
        }

        $this->info('All due reports have been dispatched to the queue.');

        return self::SUCCESS;
    }
}
