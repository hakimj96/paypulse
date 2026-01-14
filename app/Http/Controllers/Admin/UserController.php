<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with(['organization']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        if ($request->input('super_admin') === '1') {
            $query->where('is_super_admin', true);
        } elseif ($request->input('super_admin') === '0') {
            $query->where('is_super_admin', false);
        }

        $users = $query->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        $user->load(['organization.plan']);

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $organizations = Organization::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'organizations'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'organization_id' => ['nullable', 'exists:organizations,id'],
            'role' => ['required', 'in:owner,admin,member,viewer'],
            'is_super_admin' => ['nullable'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'organization_id' => $validated['organization_id'],
            'role' => $validated['role'],
            'is_super_admin' => $request->has('is_super_admin'),
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'User updated.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password reset successfully.');
    }

    public function toggleSuperAdmin(User $user): RedirectResponse
    {
        $user->update([
            'is_super_admin' => !$user->is_super_admin,
        ]);

        return back()->with('success', $user->is_super_admin ? 'User granted super admin access.' : 'Super admin access revoked.');
    }

    public function verifyEmail(User $user): RedirectResponse
    {
        if ($user->email_verified_at) {
            return back()->with('info', 'User email is already verified.');
        }

        $user->update([
            'email_verified_at' => now(),
        ]);

        return back()->with('success', 'User email verified successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is_super_admin) {
            return back()->with('error', 'Cannot delete super admin users.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted.');
    }
}
