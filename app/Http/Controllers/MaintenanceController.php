<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceWindow;
use App\Models\Monitor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    public function index(Request $request): View
    {
        $query = MaintenanceWindow::where('organization_id', Auth::user()->organization_id)
            ->with(['monitors']);

        // Filter by status (upcoming, active, past)
        $filter = $request->input('filter', 'upcoming');

        if ($filter === 'upcoming') {
            $query->where('starts_at', '>', now());
        } elseif ($filter === 'active') {
            $query->where('starts_at', '<=', now())
                ->where('ends_at', '>=', now());
        } elseif ($filter === 'past') {
            $query->where('ends_at', '<', now());
        }

        $maintenanceWindows = $query->orderBy('starts_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('maintenance.index', compact('maintenanceWindows', 'filter'));
    }

    public function create(): View
    {
        $monitors = Monitor::where('organization_id', Auth::user()->organization_id)
            ->orderBy('name')
            ->get();

        return view('maintenance.create', compact('monitors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'is_recurring' => ['boolean'],
            'recurrence_rule' => ['nullable', 'required_if:is_recurring,true', 'array'],
            'suppress_alerts' => ['boolean'],
            'show_on_status_page' => ['boolean'],
            'monitor_ids' => ['required', 'array', 'min:1'],
            'monitor_ids.*' => ['exists:monitors,id'],
        ]);

        $maintenanceWindow = MaintenanceWindow::create([
            'organization_id' => Auth::user()->organization_id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'is_recurring' => $validated['is_recurring'] ?? false,
            'recurrence_rule' => $validated['recurrence_rule'] ?? null,
            'suppress_alerts' => $validated['suppress_alerts'] ?? true,
            'show_on_status_page' => $validated['show_on_status_page'] ?? true,
            'created_by' => Auth::id(),
        ]);

        $maintenanceWindow->monitors()->attach($validated['monitor_ids']);

        return redirect()->route('maintenance.show', $maintenanceWindow)
            ->with('success', 'Maintenance window created.');
    }

    public function show(MaintenanceWindow $maintenance): View
    {
        $this->authorize('view', $maintenance);

        $maintenance->load(['monitors', 'createdBy']);

        return view('maintenance.show', compact('maintenance'));
    }

    public function edit(MaintenanceWindow $maintenance): View
    {
        $this->authorize('update', $maintenance);

        $monitors = Monitor::where('organization_id', Auth::user()->organization_id)
            ->orderBy('name')
            ->get();

        return view('maintenance.edit', compact('maintenance', 'monitors'));
    }

    public function update(Request $request, MaintenanceWindow $maintenance): RedirectResponse
    {
        $this->authorize('update', $maintenance);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'is_recurring' => ['boolean'],
            'recurrence_rule' => ['nullable', 'required_if:is_recurring,true', 'array'],
            'suppress_alerts' => ['boolean'],
            'show_on_status_page' => ['boolean'],
            'monitor_ids' => ['required', 'array', 'min:1'],
            'monitor_ids.*' => ['exists:monitors,id'],
        ]);

        $maintenance->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'is_recurring' => $validated['is_recurring'] ?? false,
            'recurrence_rule' => $validated['recurrence_rule'] ?? null,
            'suppress_alerts' => $validated['suppress_alerts'] ?? true,
            'show_on_status_page' => $validated['show_on_status_page'] ?? true,
        ]);

        $maintenance->monitors()->sync($validated['monitor_ids']);

        return redirect()->route('maintenance.show', $maintenance)
            ->with('success', 'Maintenance window updated.');
    }

    public function destroy(MaintenanceWindow $maintenance): RedirectResponse
    {
        $this->authorize('delete', $maintenance);

        $maintenance->delete();

        return redirect()->route('maintenance.index')
            ->with('success', 'Maintenance window deleted.');
    }
}
