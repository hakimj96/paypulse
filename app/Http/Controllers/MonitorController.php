<?php

namespace App\Http\Controllers;

use App\Jobs\ExecuteMonitorCheck;
use App\Models\Monitor;
use App\Models\MonitorCheck;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MonitorController extends Controller
{
    public function index(Request $request): View
    {
        $query = Monitor::where('organization_id', Auth::user()->organization_id)
            ->withCount(['incidents as active_incidents_count' => function ($query) {
                $query->where('status', '!=', 'resolved');
            }]);

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('url', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($status = $request->input('status')) {
            $query->where('last_status', $status);
        }

        // Filter by type
        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        $monitors = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('monitors.index', compact('monitors'));
    }

    public function create(): View
    {
        return view('monitors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:http,tcp,ping,dns,ssl'],
            'url' => ['required', 'string', 'max:2048'],
            'method' => ['required_if:type,http', 'in:GET,POST,PUT,PATCH,DELETE,HEAD,OPTIONS'],
            'headers' => ['nullable', 'array'],
            'body' => ['nullable', 'string'],
            'body_type' => ['required_if:type,http', 'in:none,json,form,raw'],
            'timeout_seconds' => ['required', 'integer', 'min:5', 'max:60'],
            'check_interval_seconds' => ['required', 'integer', 'min:60', 'max:3600'],
            'regions' => ['required', 'array', 'min:1'],
            'verify_ssl' => ['boolean'],
            'follow_redirects' => ['boolean'],
            'max_redirects' => ['integer', 'min:0', 'max:10'],
            'expected_status_codes' => ['nullable', 'array'],
            'auth_type' => ['required', 'in:none,basic,bearer,api_key'],
            'auth_config' => ['nullable', 'array'],
            'tags' => ['nullable', 'array'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['organization_id'] = Auth::user()->organization_id;
        $validated['is_active'] = true;
        $validated['is_paused'] = false;

        $monitor = Monitor::create($validated);

        // Dispatch first check immediately
        ExecuteMonitorCheck::dispatch($monitor, 'my');

        return redirect()->route('monitors.show', $monitor)
            ->with('success', 'Monitor created successfully.');
    }

    public function show(Monitor $monitor): View
    {
        $this->authorize('view', $monitor);

        $monitor->load(['incidents' => function ($query) {
            $query->orderBy('started_at', 'desc')->take(10);
        }]);

        // Get recent checks
        $recentChecks = MonitorCheck::where('monitor_id', $monitor->id)
            ->orderBy('checked_at', 'desc')
            ->take(50)
            ->get();

        // Calculate response time chart data (last 24 hours)
        $responseTimeData = MonitorCheck::where('monitor_id', $monitor->id)
            ->where('checked_at', '>=', now()->subHours(24))
            ->orderBy('checked_at')
            ->get(['checked_at', 'response_time_ms', 'status'])
            ->map(fn ($check) => [
                'time' => $check->checked_at->format('H:i'),
                'value' => $check->response_time_ms,
                'status' => $check->status,
            ]);

        return view('monitors.show', compact('monitor', 'recentChecks', 'responseTimeData'));
    }

    public function edit(Monitor $monitor): View
    {
        $this->authorize('update', $monitor);

        return view('monitors.edit', compact('monitor'));
    }

    public function update(Request $request, Monitor $monitor): RedirectResponse
    {
        $this->authorize('update', $monitor);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:http,tcp,ping,dns,ssl'],
            'url' => ['required', 'string', 'max:2048'],
            'method' => ['required_if:type,http', 'in:GET,POST,PUT,PATCH,DELETE,HEAD,OPTIONS'],
            'headers' => ['nullable', 'array'],
            'body' => ['nullable', 'string'],
            'body_type' => ['required_if:type,http', 'in:none,json,form,raw'],
            'timeout_seconds' => ['required', 'integer', 'min:5', 'max:60'],
            'check_interval_seconds' => ['required', 'integer', 'min:60', 'max:3600'],
            'regions' => ['required', 'array', 'min:1'],
            'verify_ssl' => ['boolean'],
            'follow_redirects' => ['boolean'],
            'max_redirects' => ['integer', 'min:0', 'max:10'],
            'expected_status_codes' => ['nullable', 'array'],
            'auth_type' => ['required', 'in:none,basic,bearer,api_key'],
            'auth_config' => ['nullable', 'array'],
            'tags' => ['nullable', 'array'],
            'notes' => ['nullable', 'string'],
        ]);

        $monitor->update($validated);

        return redirect()->route('monitors.show', $monitor)
            ->with('success', 'Monitor updated successfully.');
    }

    public function destroy(Monitor $monitor): RedirectResponse
    {
        $this->authorize('delete', $monitor);

        $monitor->delete();

        return redirect()->route('monitors.index')
            ->with('success', 'Monitor deleted successfully.');
    }

    public function pause(Monitor $monitor): RedirectResponse
    {
        $this->authorize('update', $monitor);

        $monitor->update(['is_paused' => true]);

        return back()->with('success', 'Monitor paused.');
    }

    public function resume(Monitor $monitor): RedirectResponse
    {
        $this->authorize('update', $monitor);

        $monitor->update(['is_paused' => false]);

        return back()->with('success', 'Monitor resumed.');
    }

    public function checkNow(Monitor $monitor): RedirectResponse
    {
        $this->authorize('update', $monitor);

        foreach ($monitor->regions as $region) {
            ExecuteMonitorCheck::dispatch($monitor, $region);
        }

        return back()->with('success', 'Check dispatched.');
    }
}
