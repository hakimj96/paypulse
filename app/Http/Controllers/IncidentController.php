<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\IncidentUpdate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class IncidentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Incident::whereHas('monitor', function ($q) {
            $q->where('organization_id', Auth::user()->organization_id);
        })->with(['monitor']);

        // Filter by status
        if ($status = $request->input('status')) {
            if ($status === 'active') {
                $query->where('status', '!=', 'resolved');
            } else {
                $query->where('status', $status);
            }
        }

        // Filter by monitor
        if ($monitorId = $request->input('monitor_id')) {
            $query->where('monitor_id', $monitorId);
        }

        $incidents = $query->orderBy('started_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('incidents.index', compact('incidents'));
    }

    public function show(Incident $incident): View
    {
        $this->authorize('view', $incident);

        $incident->load(['monitor', 'updates.user', 'acknowledgedByUser']);

        return view('incidents.show', compact('incident'));
    }

    public function update(Request $request, Incident $incident): RedirectResponse
    {
        $this->authorize('update', $incident);

        // Handle notes-only update (for post-mortem)
        if ($request->has('update_notes_only')) {
            $validated = $request->validate([
                'notes' => ['nullable', 'string', 'max:10000'],
            ]);

            $incident->update(['notes' => $validated['notes']]);

            return redirect()->route('incidents.show', $incident)
                ->with('success', 'Notes updated.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:investigating,identified,monitoring,resolved'],
            'message' => ['required', 'string', 'max:5000'],
            'is_public' => ['boolean'],
        ]);

        // Create incident update
        IncidentUpdate::create([
            'incident_id' => $incident->id,
            'user_id' => Auth::id(),
            'status' => $validated['status'],
            'message' => $validated['message'],
            'is_public' => $validated['is_public'] ?? true,
        ]);

        // Update incident status
        $incident->update(['status' => $validated['status']]);

        if ($validated['status'] === 'resolved') {
            $incident->update([
                'resolved_at' => now(),
                'duration_seconds' => now()->diffInSeconds($incident->started_at),
            ]);
        }

        return redirect()->route('incidents.show', $incident)
            ->with('success', 'Incident updated.');
    }

    public function acknowledge(Incident $incident): RedirectResponse
    {
        $this->authorize('update', $incident);

        $incident->update([
            'acknowledged_at' => now(),
            'acknowledged_by' => Auth::id(),
        ]);

        return back()->with('success', 'Incident acknowledged.');
    }

    public function resolve(Request $request, Incident $incident): RedirectResponse
    {
        $this->authorize('update', $incident);

        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:5000'],
        ]);

        // Create resolution update
        IncidentUpdate::create([
            'incident_id' => $incident->id,
            'user_id' => Auth::id(),
            'status' => 'resolved',
            'message' => $validated['message'] ?? 'Issue has been resolved.',
            'is_public' => true,
        ]);

        $incident->update([
            'status' => 'resolved',
            'resolved_at' => now(),
            'duration_seconds' => now()->diffInSeconds($incident->started_at),
        ]);

        return redirect()->route('incidents.show', $incident)
            ->with('success', 'Incident resolved.');
    }
}
