<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Organization::with(['plan'])
            ->withCount(['users', 'monitors', 'incidents']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('billing_email', 'like', "%{$search}%");
            });
        }

        if ($planId = $request->input('plan_id')) {
            $query->where('plan_id', $planId);
        }

        $organizations = $query->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        $plans = Plan::orderBy('sort_order')->get();

        return view('admin.organizations.index', compact('organizations', 'plans'));
    }

    public function show(Organization $organization): View
    {
        $organization->load(['plan', 'users', 'monitors.incidents']);

        $stats = [
            'total_monitors' => $organization->monitors->count(),
            'active_monitors' => $organization->monitors->where('is_active', true)->where('is_paused', false)->count(),
            'total_incidents' => $organization->monitors->flatMap->incidents->count(),
            'active_incidents' => $organization->monitors->flatMap->incidents->where('status', '!=', 'resolved')->count(),
        ];

        return view('admin.organizations.show', compact('organization', 'stats'));
    }

    public function edit(Organization $organization): View
    {
        $plans = Plan::orderBy('sort_order')->get();

        return view('admin.organizations.edit', compact('organization', 'plans'));
    }

    public function update(Request $request, Organization $organization): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'plan_id' => ['nullable', 'exists:plans,id'],
            'billing_email' => ['nullable', 'email', 'max:255'],
            'trial_ends_at' => ['nullable', 'date'],
        ]);

        $organization->update($validated);

        return redirect()->route('admin.organizations.show', $organization)
            ->with('success', 'Organization updated.');
    }

    public function destroy(Organization $organization): RedirectResponse
    {
        $organization->delete();

        return redirect()->route('admin.organizations.index')
            ->with('success', 'Organization deleted.');
    }
}
