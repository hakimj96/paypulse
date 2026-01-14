<?php

namespace App\Providers;

use App\Events\IncidentCreated;
use App\Events\IncidentResolved;
use App\Events\MonitorChecked;
use App\Listeners\DispatchAlerts;
use App\Listeners\HandleMonitorCheck;
use App\Models\AlertChannel;
use App\Models\AlertPolicy;
use App\Models\Incident;
use App\Models\MaintenanceWindow;
use App\Models\Monitor;
use App\Models\ScheduledReport;
use App\Models\StatusPage;
use App\Observers\IncidentObserver;
use App\Observers\MonitorObserver;
use App\Policies\AlertChannelPolicy;
use App\Policies\AlertPolicyPolicy;
use App\Policies\IncidentPolicy;
use App\Policies\MaintenanceWindowPolicy;
use App\Policies\MonitorPolicy;
use App\Policies\ScheduledReportPolicy;
use App\Policies\StatusPagePolicy;
use App\Services\AlertDispatcher\AlertDispatcherManager;
use App\Services\MonitorChecker\MonitorCheckerManager;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register Monitor Checker as singleton
        $this->app->singleton(MonitorCheckerManager::class, function ($app) {
            return new MonitorCheckerManager();
        });

        // Register Alert Dispatcher as singleton
        $this->app->singleton(AlertDispatcherManager::class, function ($app) {
            return new AlertDispatcherManager();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Configure rate limiters
        $this->configureRateLimiting();

        // Register model observers for cache invalidation
        Monitor::observe(MonitorObserver::class);
        Incident::observe(IncidentObserver::class);

        // Register event listeners
        Event::listen(MonitorChecked::class, HandleMonitorCheck::class);
        Event::subscribe(DispatchAlerts::class);

        // Register policies
        Gate::policy(Monitor::class, MonitorPolicy::class);
        Gate::policy(Incident::class, IncidentPolicy::class);
        Gate::policy(AlertChannel::class, AlertChannelPolicy::class);
        Gate::policy(AlertPolicy::class, AlertPolicyPolicy::class);
        Gate::policy(MaintenanceWindow::class, MaintenanceWindowPolicy::class);
        Gate::policy(StatusPage::class, StatusPagePolicy::class);
        Gate::policy(ScheduledReport::class, ScheduledReportPolicy::class);
    }

    protected function configureRateLimiting(): void
    {
        // Default API rate limit: 60 requests per minute
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Stricter limit for write operations: 30 requests per minute
        RateLimiter::for('api-write', function (Request $request) {
            return Limit::perMinute(30)->by($request->user()?->id ?: $request->ip());
        });

        // Very strict limit for heavy operations like bulk imports: 10 per minute
        RateLimiter::for('api-heavy', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });

        // Limit for unauthenticated endpoints (public status pages, health): 30 per minute
        RateLimiter::for('api-public', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });

        // Limit for authentication attempts: 5 per minute
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->input('email') . $request->ip());
        });
    }
}
