<?php

namespace App\Http\Controllers;

use App\Models\AlertChannel;
use App\Models\AlertPolicy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AlertPolicyController extends Controller
{
    public function index(): View
    {
        $alertPolicies = AlertPolicy::where('organization_id', Auth::user()->organization_id)
            ->with(['channels'])
            ->orderBy('name')
            ->paginate(15);

        return view('alert-policies.index', compact('alertPolicies'));
    }

    public function create(): View
    {
        $alertChannels = AlertChannel::where('organization_id', Auth::user()->organization_id)
            ->where('is_enabled', true)
            ->orderBy('name')
            ->get();

        return view('alert-policies.create', compact('alertChannels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'trigger_on' => ['required', 'array', 'min:1'],
            'trigger_on.*' => ['in:downtime,degraded,ssl_expiry,ssl_error,recovery'],
            'consecutive_failures' => ['required', 'integer', 'min:1', 'max:10'],
            'cooldown_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'is_enabled' => ['boolean'],
            'channel_ids' => ['required', 'array', 'min:1'],
            'channel_ids.*' => ['exists:alert_channels,id'],
        ]);

        $alertPolicy = AlertPolicy::create([
            'organization_id' => Auth::user()->organization_id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'trigger_on' => $validated['trigger_on'],
            'consecutive_failures' => $validated['consecutive_failures'],
            'cooldown_minutes' => $validated['cooldown_minutes'],
            'is_enabled' => $validated['is_enabled'] ?? true,
        ]);

        $alertPolicy->channels()->attach($validated['channel_ids']);

        return redirect()->route('alert-policies.index')
            ->with('success', 'Alert policy created.');
    }

    public function show(AlertPolicy $alertPolicy): View
    {
        $this->authorize('view', $alertPolicy);

        $alertPolicy->load(['channels', 'monitors']);

        return view('alert-policies.show', compact('alertPolicy'));
    }

    public function edit(AlertPolicy $alertPolicy): View
    {
        $this->authorize('update', $alertPolicy);

        $alertChannels = AlertChannel::where('organization_id', Auth::user()->organization_id)
            ->where('is_enabled', true)
            ->orderBy('name')
            ->get();

        return view('alert-policies.edit', compact('alertPolicy', 'alertChannels'));
    }

    public function update(Request $request, AlertPolicy $alertPolicy): RedirectResponse
    {
        $this->authorize('update', $alertPolicy);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'trigger_on' => ['required', 'array', 'min:1'],
            'trigger_on.*' => ['in:downtime,degraded,ssl_expiry,ssl_error,recovery'],
            'consecutive_failures' => ['required', 'integer', 'min:1', 'max:10'],
            'cooldown_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'is_enabled' => ['boolean'],
            'channel_ids' => ['required', 'array', 'min:1'],
            'channel_ids.*' => ['exists:alert_channels,id'],
        ]);

        $alertPolicy->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'trigger_on' => $validated['trigger_on'],
            'consecutive_failures' => $validated['consecutive_failures'],
            'cooldown_minutes' => $validated['cooldown_minutes'],
            'is_enabled' => $validated['is_enabled'] ?? true,
        ]);

        $alertPolicy->channels()->sync($validated['channel_ids']);

        return redirect()->route('alert-policies.show', $alertPolicy)
            ->with('success', 'Alert policy updated.');
    }

    public function destroy(AlertPolicy $alertPolicy): RedirectResponse
    {
        $this->authorize('delete', $alertPolicy);

        $alertPolicy->delete();

        return redirect()->route('alert-policies.index')
            ->with('success', 'Alert policy deleted.');
    }
}
