<?php

use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController as AdminAuthenticatedSessionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrganizationController as AdminOrganizationController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Admin\SystemSettingController as AdminSystemSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AlertChannelController;
use App\Http\Controllers\AlertPolicyController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\MonitorController;
use App\Http\Controllers\ScheduledReportController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StatusPageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('welcome');
    })->name('home');

    Route::get('pricing', function () {
        return view('pricing');
    })->name('pricing');

    Route::get('features', function () {
        return view('features');
    })->name('features');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Monitors
    Route::resource('monitors', MonitorController::class);
    Route::post('monitors/{monitor}/pause', [MonitorController::class, 'pause'])->name('monitors.pause');
    Route::post('monitors/{monitor}/resume', [MonitorController::class, 'resume'])->name('monitors.resume');
    Route::post('monitors/{monitor}/check-now', [MonitorController::class, 'checkNow'])->name('monitors.check-now');

    // Incidents
    Route::resource('incidents', IncidentController::class)->only(['index', 'show', 'update']);
    Route::post('incidents/{incident}/acknowledge', [IncidentController::class, 'acknowledge'])->name('incidents.acknowledge');
    Route::post('incidents/{incident}/resolve', [IncidentController::class, 'resolve'])->name('incidents.resolve');

    // Maintenance Windows
    Route::resource('maintenance', MaintenanceController::class);

    // Alert Channels
    Route::resource('alert-channels', AlertChannelController::class);
    Route::post('alert-channels/{alertChannel}/test', [AlertChannelController::class, 'test'])->name('alert-channels.test');

    // Alert Policies
    Route::resource('alert-policies', AlertPolicyController::class);

    // Status Pages
    Route::resource('status-pages', StatusPageController::class);

    // Analytics
    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('analytics/export', [AnalyticsController::class, 'export'])->name('analytics.export');

    // Scheduled Reports
    Route::resource('reports', ScheduledReportController::class);
    Route::post('reports/{report}/toggle', [ScheduledReportController::class, 'toggle'])->name('reports.toggle');

    // Global Search
    Route::get('search', [SearchController::class, 'search'])->name('search');

    // Documentation
    Route::get('docs/api', [DocumentationController::class, 'apiDocs'])->name('docs.api');
    Route::get('docs/guide', [DocumentationController::class, 'userGuide'])->name('docs.guide');

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('profile', [SettingsController::class, 'profile'])->name('profile');
        Route::put('profile', [SettingsController::class, 'updateProfile'])->name('profile.update');
        Route::put('password', [SettingsController::class, 'updatePassword'])->name('password.update');
        Route::get('organization', [SettingsController::class, 'organization'])->name('organization');
        Route::put('organization', [SettingsController::class, 'updateOrganization'])->name('organization.update');
        Route::get('billing', [SettingsController::class, 'billing'])->name('billing');
        Route::post('billing/change-plan', [SettingsController::class, 'changePlan'])->name('billing.change-plan');
        Route::get('api-tokens', [SettingsController::class, 'apiTokens'])->name('api-tokens');
        Route::post('api-tokens', [SettingsController::class, 'createApiToken'])->name('api-tokens.store');
        Route::delete('api-tokens/{token}', [SettingsController::class, 'deleteApiToken'])->name('api-tokens.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| Public Status Page Routes
|--------------------------------------------------------------------------
*/

Route::get('status/{slug}', [StatusPageController::class, 'public'])->name('status.public');
Route::post('status/{slug}/subscribe', [StatusPageController::class, 'subscribe'])->name('status.subscribe');

/*
|--------------------------------------------------------------------------
| Admin Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AdminAuthenticatedSessionController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| Super Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('logout', [AdminAuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Organizations
    Route::resource('organizations', AdminOrganizationController::class)->except(['create', 'store']);

    // Users
    Route::resource('users', AdminUserController::class)->except(['create', 'store']);
    Route::post('users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])->name('users.reset-password');
    Route::post('users/{user}/toggle-super-admin', [AdminUserController::class, 'toggleSuperAdmin'])->name('users.toggle-super-admin');
    Route::post('users/{user}/verify-email', [AdminUserController::class, 'verifyEmail'])->name('users.verify-email');

    // Plans
    Route::resource('plans', AdminPlanController::class);

    // Audit Logs
    Route::get('audit-logs', [AdminAuditLogController::class, 'index'])->name('audit-logs.index');
    Route::get('audit-logs/{auditLog}', [AdminAuditLogController::class, 'show'])->name('audit-logs.show');

    // System Settings
    Route::get('settings', [AdminSystemSettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [AdminSystemSettingController::class, 'update'])->name('settings.update');
    Route::post('settings/clear-cache', [AdminSystemSettingController::class, 'clearCache'])->name('settings.clear-cache');
});
