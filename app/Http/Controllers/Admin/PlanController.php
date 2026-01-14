<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index(): View
    {
        $plans = Plan::withCount('organizations')
            ->orderBy('price_monthly')
            ->get();

        return view('admin.plans.index', compact('plans'));
    }

    public function create(): View
    {
        return view('admin.plans.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:100', 'unique:plans,slug', 'regex:/^[a-z0-9-]+$/'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'billing_period' => ['required', 'in:monthly,yearly'],
            'monitors_limit' => ['nullable', 'integer', 'min:1'],
            'users_limit' => ['nullable', 'integer', 'min:1'],
            'check_interval_minutes' => ['required', 'integer', 'min:1'],
            'retention_days' => ['required', 'integer', 'min:1'],
            'status_pages_limit' => ['nullable', 'integer', 'min:1'],
            'features' => ['nullable', 'array'],
            'is_active' => ['nullable'],
        ]);

        // Convert minutes to seconds for storage
        $validated['check_interval_seconds'] = ($validated['check_interval_minutes'] ?? 5) * 60;
        unset($validated['check_interval_minutes']);

        // Handle price based on billing period
        $price = $validated['price'];
        $billingPeriod = $validated['billing_period'];
        unset($validated['price'], $validated['billing_period']);

        if ($billingPeriod === 'monthly') {
            $validated['price_monthly'] = $price;
            $validated['price_yearly'] = $price * 10;
        } else {
            $validated['price_yearly'] = $price;
            $validated['price_monthly'] = $price / 10;
        }

        // Map users_limit to team_members_limit
        if (isset($validated['users_limit'])) {
            $validated['team_members_limit'] = $validated['users_limit'];
            unset($validated['users_limit']);
        }

        $validated['is_active'] = $request->has('is_active');

        Plan::create($validated);

        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan created.');
    }

    public function edit(Plan $plan): View
    {
        $plan->loadCount('organizations');

        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, Plan $plan): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:100', 'unique:plans,slug,' . $plan->id, 'regex:/^[a-z0-9-]+$/'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'billing_period' => ['required', 'in:monthly,yearly'],
            'monitors_limit' => ['nullable', 'integer', 'min:1'],
            'users_limit' => ['nullable', 'integer', 'min:1'],
            'check_interval_minutes' => ['required', 'integer', 'min:1'],
            'retention_days' => ['required', 'integer', 'min:1'],
            'status_pages_limit' => ['nullable', 'integer', 'min:1'],
            'features' => ['nullable', 'array'],
            'is_active' => ['nullable'],
        ]);

        // Convert minutes to seconds for storage
        $validated['check_interval_seconds'] = ($validated['check_interval_minutes'] ?? 5) * 60;
        unset($validated['check_interval_minutes']);

        // Handle price based on billing period
        $price = $validated['price'];
        $billingPeriod = $validated['billing_period'];
        unset($validated['price'], $validated['billing_period']);

        if ($billingPeriod === 'monthly') {
            $validated['price_monthly'] = $price;
            $validated['price_yearly'] = $price * 10;
        } else {
            $validated['price_yearly'] = $price;
            $validated['price_monthly'] = $price / 10;
        }

        // Map users_limit to team_members_limit
        if (isset($validated['users_limit'])) {
            $validated['team_members_limit'] = $validated['users_limit'];
            unset($validated['users_limit']);
        }

        $validated['is_active'] = $request->has('is_active');

        $plan->update($validated);

        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan updated.');
    }

    public function destroy(Plan $plan): RedirectResponse
    {
        if ($plan->organizations()->exists()) {
            return back()->with('error', 'Cannot delete plan with active organizations.');
        }

        $plan->delete();

        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan deleted.');
    }
}
