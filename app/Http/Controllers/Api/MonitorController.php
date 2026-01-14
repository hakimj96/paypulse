<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Monitor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MonitorController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $monitors = $request->user()->organization
            ->monitors()
            ->with('assertions')
            ->when($request->status, fn ($q, $status) => $q->where('last_status', $status))
            ->when($request->type, fn ($q, $type) => $q->where('type', $type))
            ->when($request->search, fn ($q, $search) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate($request->per_page ?? 15);

        return response()->json($monitors);
    }

    public function store(Request $request): JsonResponse
    {
        $organization = $request->user()->organization;

        // Check plan limits
        if (!$organization->canAddMonitor()) {
            return response()->json([
                'message' => 'Monitor limit reached for your plan',
            ], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['http', 'tcp', 'ping', 'dns', 'ssl'])],
            'url' => ['required', 'string', 'max:2048'],
            'method' => ['nullable', Rule::in(['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'])],
            'headers' => ['nullable', 'array'],
            'body' => ['nullable', 'string'],
            'body_type' => ['nullable', Rule::in(['none', 'json', 'form', 'raw'])],
            'timeout_seconds' => ['nullable', 'integer', 'min:5', 'max:60'],
            'check_interval_seconds' => ['nullable', 'integer', 'min:' . $organization->plan->check_interval_seconds],
            'regions' => ['nullable', 'array'],
            'regions.*' => ['string', Rule::in(array_keys(config('regions.available')))],
            'verify_ssl' => ['nullable', 'boolean'],
            'follow_redirects' => ['nullable', 'boolean'],
            'expected_status_codes' => ['nullable', 'array'],
            'expected_status_codes.*' => ['integer', 'min:100', 'max:599'],
            'auth_type' => ['nullable', Rule::in(['none', 'basic', 'bearer', 'api_key'])],
            'auth_config' => ['nullable', 'array'],
            'tags' => ['nullable', 'array'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['organization_id'] = $organization->id;

        $monitor = Monitor::create($validated);

        return response()->json([
            'message' => 'Monitor created successfully',
            'data' => $monitor,
        ], 201);
    }

    public function show(Request $request, Monitor $monitor): JsonResponse
    {
        // Ensure user can access this monitor
        if ($monitor->organization_id !== $request->user()->organization_id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $monitor->load(['assertions', 'alertPolicies']);

        return response()->json(['data' => $monitor]);
    }

    public function update(Request $request, Monitor $monitor): JsonResponse
    {
        if ($monitor->organization_id !== $request->user()->organization_id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $organization = $request->user()->organization;

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'url' => ['sometimes', 'string', 'max:2048'],
            'method' => ['nullable', Rule::in(['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'])],
            'headers' => ['nullable', 'array'],
            'body' => ['nullable', 'string'],
            'body_type' => ['nullable', Rule::in(['none', 'json', 'form', 'raw'])],
            'timeout_seconds' => ['nullable', 'integer', 'min:5', 'max:60'],
            'check_interval_seconds' => ['nullable', 'integer', 'min:' . $organization->plan->check_interval_seconds],
            'regions' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
            'is_paused' => ['nullable', 'boolean'],
            'verify_ssl' => ['nullable', 'boolean'],
            'follow_redirects' => ['nullable', 'boolean'],
            'expected_status_codes' => ['nullable', 'array'],
            'auth_type' => ['nullable', Rule::in(['none', 'basic', 'bearer', 'api_key'])],
            'auth_config' => ['nullable', 'array'],
            'tags' => ['nullable', 'array'],
            'notes' => ['nullable', 'string'],
        ]);

        $monitor->update($validated);

        return response()->json([
            'message' => 'Monitor updated successfully',
            'data' => $monitor->fresh(),
        ]);
    }

    public function destroy(Request $request, Monitor $monitor): JsonResponse
    {
        if ($monitor->organization_id !== $request->user()->organization_id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $monitor->delete();

        return response()->json(['message' => 'Monitor deleted successfully']);
    }

    public function pause(Request $request, Monitor $monitor): JsonResponse
    {
        if ($monitor->organization_id !== $request->user()->organization_id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $monitor->update(['is_paused' => true]);

        return response()->json([
            'message' => 'Monitor paused successfully',
            'data' => $monitor->fresh(),
        ]);
    }

    public function resume(Request $request, Monitor $monitor): JsonResponse
    {
        if ($monitor->organization_id !== $request->user()->organization_id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $monitor->update(['is_paused' => false]);

        return response()->json([
            'message' => 'Monitor resumed successfully',
            'data' => $monitor->fresh(),
        ]);
    }

    public function checks(Request $request, Monitor $monitor): JsonResponse
    {
        if ($monitor->organization_id !== $request->user()->organization_id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $checks = $monitor->checks()
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->region, fn ($q, $region) => $q->where('region', $region))
            ->when($request->from, fn ($q, $from) => $q->where('checked_at', '>=', $from))
            ->when($request->to, fn ($q, $to) => $q->where('checked_at', '<=', $to))
            ->orderBy('checked_at', 'desc')
            ->paginate($request->per_page ?? 50);

        return response()->json($checks);
    }

    public function stats(Request $request, Monitor $monitor): JsonResponse
    {
        if ($monitor->organization_id !== $request->user()->organization_id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $days = $request->days ?? 30;

        $stats = $monitor->dailyStatistics()
            ->where('date', '>=', now()->subDays($days))
            ->orderBy('date')
            ->get();

        return response()->json([
            'data' => $stats,
            'summary' => [
                'uptime_24h' => $monitor->uptime_24h,
                'uptime_7d' => $monitor->uptime_7d,
                'uptime_30d' => $monitor->uptime_30d,
                'last_status' => $monitor->last_status,
                'last_checked_at' => $monitor->last_checked_at,
                'last_response_time_ms' => $monitor->last_response_time_ms,
            ],
        ]);
    }
}
