<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\UserApiToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function profile(): View
    {
        return view('settings.profile', [
            'user' => Auth::user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'timezone' => ['nullable', 'string', 'max:100'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password updated.');
    }

    public function organization(): View
    {
        $user = Auth::user();
        $organization = $user->organization;

        return view('settings.organization', compact('organization'));
    }

    public function updateOrganization(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user->role !== 'owner' && $user->role !== 'admin') {
            abort(403, 'Only organization owners and admins can update organization settings.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'billing_email' => ['nullable', 'email', 'max:255'],
            'timezone' => ['nullable', 'string', 'max:100'],
        ]);

        $user->organization->update($validated);

        return back()->with('success', 'Organization updated.');
    }

    public function apiTokens(): View
    {
        $user = Auth::user();
        $tokens = UserApiToken::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('settings.api-tokens', compact('tokens'));
    }

    public function createApiToken(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'abilities' => ['nullable', 'array'],
            'abilities.*' => ['string'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        $token = Str::random(64);

        UserApiToken::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'token' => hash('sha256', $token),
            'abilities' => $validated['abilities'] ?? ['*'],
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return back()->with('token', $token)
            ->with('success', 'API token created. Copy it now - it won\'t be shown again.');
    }

    public function deleteApiToken(UserApiToken $token): RedirectResponse
    {
        if ($token->user_id !== Auth::id()) {
            abort(403);
        }

        $token->delete();

        return back()->with('success', 'API token deleted.');
    }

    public function billing(): View
    {
        $user = Auth::user();
        $organization = $user->organization;
        $currentPlan = $organization->plan;
        $plans = Plan::where('is_active', true)->orderBy('price_monthly')->get();

        return view('settings.billing', compact('organization', 'currentPlan', 'plans'));
    }

    public function changePlan(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user->role !== 'owner' && $user->role !== 'admin') {
            abort(403, 'Only organization owners and admins can change plans.');
        }

        $validated = $request->validate([
            'plan_id' => ['required', 'exists:plans,id'],
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);
        $organization = $user->organization;

        // Check if downgrading would exceed limits
        if ($organization->monitors()->count() > $plan->monitors_limit) {
            return back()->with('error', "Cannot downgrade: You have {$organization->monitors()->count()} monitors, but the {$plan->name} plan only allows {$plan->monitors_limit}.");
        }

        if ($organization->users()->count() > $plan->team_members_limit) {
            return back()->with('error', "Cannot downgrade: You have {$organization->users()->count()} team members, but the {$plan->name} plan only allows {$plan->team_members_limit}.");
        }

        $organization->update(['plan_id' => $plan->id]);

        return back()->with('success', "Successfully changed to the {$plan->name} plan.");
    }
}
