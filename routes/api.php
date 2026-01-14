<?php

use App\Http\Controllers\Api\AlertChannelController;
use App\Http\Controllers\Api\IncidentController;
use App\Http\Controllers\Api\MonitorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

// Public endpoints with rate limiting
Route::middleware('throttle:api-public')->group(function () {
    Route::get('/health', function () {
        return response()->json(['status' => 'ok', 'timestamp' => now()->toIso8601String()]);
    });
});

// Authenticated API routes with rate limiting
Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    // Current user
    Route::get('/user', function (Request $request) {
        return response()->json([
            'data' => $request->user()->load('organization.plan'),
        ]);
    });

    // Read operations (GET requests) - standard rate limit
    Route::get('/monitors', [MonitorController::class, 'index']);
    Route::get('/monitors/{monitor}', [MonitorController::class, 'show']);
    Route::get('/monitors/{monitor}/checks', [MonitorController::class, 'checks']);
    Route::get('/monitors/{monitor}/stats', [MonitorController::class, 'stats']);
    Route::get('/incidents', [IncidentController::class, 'index']);
    Route::get('/incidents/{incident}', [IncidentController::class, 'show']);
    Route::get('/incidents/{incident}/updates', [IncidentController::class, 'updates']);
    Route::get('/alert-channels', [AlertChannelController::class, 'index']);
    Route::get('/alert-channels/{alertChannel}', [AlertChannelController::class, 'show']);

    // Dashboard summary
    Route::get('/dashboard', function (Request $request) {
        $organization = $request->user()->organization;

        $monitors = $organization->monitors()->get();
        $activeIncidents = $organization->monitors()
            ->whereHas('incidents', fn ($q) => $q->active())
            ->count();

        return response()->json([
            'data' => [
                'monitors' => [
                    'total' => $monitors->count(),
                    'up' => $monitors->where('last_status', 'up')->count(),
                    'down' => $monitors->where('last_status', 'down')->count(),
                    'degraded' => $monitors->where('last_status', 'degraded')->count(),
                    'unknown' => $monitors->where('last_status', 'unknown')->count(),
                    'paused' => $monitors->where('is_paused', true)->count(),
                ],
                'active_incidents' => $activeIncidents,
                'plan' => [
                    'name' => $organization->plan->name,
                    'monitors_limit' => $organization->plan->monitors_limit,
                    'monitors_used' => $monitors->count(),
                ],
            ],
        ]);
    });
});

// Write operations with stricter rate limiting
Route::middleware(['auth:sanctum', 'throttle:api-write'])->group(function () {
    // Monitor write operations
    Route::post('/monitors', [MonitorController::class, 'store']);
    Route::put('/monitors/{monitor}', [MonitorController::class, 'update']);
    Route::patch('/monitors/{monitor}', [MonitorController::class, 'update']);
    Route::delete('/monitors/{monitor}', [MonitorController::class, 'destroy']);
    Route::post('/monitors/{monitor}/pause', [MonitorController::class, 'pause']);
    Route::post('/monitors/{monitor}/resume', [MonitorController::class, 'resume']);

    // Incident write operations
    Route::post('/incidents/{incident}/acknowledge', [IncidentController::class, 'acknowledge']);
    Route::post('/incidents/{incident}/resolve', [IncidentController::class, 'resolve']);
    Route::post('/incidents/{incident}/update', [IncidentController::class, 'update']);

    // Alert Channel write operations
    Route::post('/alert-channels', [AlertChannelController::class, 'store']);
    Route::put('/alert-channels/{alertChannel}', [AlertChannelController::class, 'update']);
    Route::patch('/alert-channels/{alertChannel}', [AlertChannelController::class, 'update']);
    Route::delete('/alert-channels/{alertChannel}', [AlertChannelController::class, 'destroy']);
    Route::post('/alert-channels/{alertChannel}/test', [AlertChannelController::class, 'test']);
});
