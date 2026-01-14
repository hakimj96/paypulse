<?php

use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

// Run monitor checks every minute
Schedule::command('monitors:check')
    ->everyMinute()
    ->withoutOverlapping()
    ->runInBackground();

// Aggregate daily statistics at midnight
Schedule::command('stats:aggregate')
    ->dailyAt('00:15')
    ->withoutOverlapping();

// Purge old data weekly
Schedule::command('data:purge')
    ->weeklyOn(0, '03:00') // Sunday at 3 AM
    ->withoutOverlapping();

// Horizon snapshot for metrics (if using Horizon)
Schedule::command('horizon:snapshot')
    ->everyFiveMinutes();

// Process queue jobs (fallback for environments without supervisor/horizon)
// Only runs if QUEUE_FALLBACK_ENABLED=true
if (env('QUEUE_FALLBACK_ENABLED', false)) {
    Schedule::command('queue:work --queue=alerts,monitors,default --stop-when-empty --max-time=55')
        ->everyMinute()
        ->withoutOverlapping()
        ->runInBackground();
}

// Retry failed jobs daily
Schedule::command('queue:retry all')
    ->dailyAt('04:00');

// Prune failed jobs older than 7 days
Schedule::command('queue:prune-failed --hours=168')
    ->daily();

// Process scheduled reports
Schedule::command('reports:send')
    ->everyMinute()
    ->withoutOverlapping();
