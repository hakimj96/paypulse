<?php

namespace App\Http\Controllers;

use App\Models\Monitor;
use App\Models\StatusPage;
use App\Models\StatusPageSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StatusPageController extends Controller
{
    public function index(): View
    {
        $statusPages = StatusPage::where('organization_id', Auth::user()->organization_id)
            ->withCount(['subscribers', 'components'])
            ->orderBy('name')
            ->paginate(15);

        return view('status-pages.index', compact('statusPages'));
    }

    public function create(): View
    {
        $monitors = Monitor::where('organization_id', Auth::user()->organization_id)
            ->orderBy('name')
            ->get();

        return view('status-pages.create', compact('monitors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:100', 'unique:status_pages,slug', 'regex:/^[a-z0-9-]+$/'],
            'custom_domain' => ['nullable', 'string', 'max:255'],
            'logo_url' => ['nullable', 'url', 'max:2048'],
            'favicon_url' => ['nullable', 'url', 'max:2048'],
            'primary_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_public' => ['boolean'],
            'show_uptime' => ['boolean'],
            'show_response_time' => ['boolean'],
            'allow_subscriptions' => ['boolean'],
            'custom_css' => ['nullable', 'string', 'max:10000'],
            'custom_header' => ['nullable', 'string', 'max:5000'],
            'custom_footer' => ['nullable', 'string', 'max:5000'],
        ]);

        $statusPage = StatusPage::create([
            'organization_id' => Auth::user()->organization_id,
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'custom_domain' => $validated['custom_domain'] ?? null,
            'logo_url' => $validated['logo_url'] ?? null,
            'favicon_url' => $validated['favicon_url'] ?? null,
            'primary_color' => $validated['primary_color'] ?? '#0066FF',
            'is_public' => $validated['is_public'] ?? true,
            'show_uptime' => $validated['show_uptime'] ?? true,
            'show_response_time' => $validated['show_response_time'] ?? true,
            'allow_subscriptions' => $validated['allow_subscriptions'] ?? true,
            'custom_css' => $validated['custom_css'] ?? null,
            'custom_header' => $validated['custom_header'] ?? null,
            'custom_footer' => $validated['custom_footer'] ?? null,
        ]);

        return redirect()->route('status-pages.show', $statusPage)
            ->with('success', 'Status page created.');
    }

    public function show(StatusPage $statusPage): View
    {
        $this->authorize('view', $statusPage);

        $statusPage->load(['components.monitor', 'subscribers']);

        return view('status-pages.show', compact('statusPage'));
    }

    public function edit(StatusPage $statusPage): View
    {
        $this->authorize('update', $statusPage);

        $monitors = Monitor::where('organization_id', Auth::user()->organization_id)
            ->orderBy('name')
            ->get();

        return view('status-pages.edit', compact('statusPage', 'monitors'));
    }

    public function update(Request $request, StatusPage $statusPage): RedirectResponse
    {
        $this->authorize('update', $statusPage);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:100', 'unique:status_pages,slug,'.$statusPage->id, 'regex:/^[a-z0-9-]+$/'],
            'custom_domain' => ['nullable', 'string', 'max:255'],
            'logo_url' => ['nullable', 'url', 'max:2048'],
            'favicon_url' => ['nullable', 'url', 'max:2048'],
            'primary_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_public' => ['boolean'],
            'show_uptime' => ['boolean'],
            'show_response_time' => ['boolean'],
            'allow_subscriptions' => ['boolean'],
            'custom_css' => ['nullable', 'string', 'max:10000'],
            'custom_header' => ['nullable', 'string', 'max:5000'],
            'custom_footer' => ['nullable', 'string', 'max:5000'],
        ]);

        $statusPage->update($validated);

        return redirect()->route('status-pages.show', $statusPage)
            ->with('success', 'Status page updated.');
    }

    public function destroy(StatusPage $statusPage): RedirectResponse
    {
        $this->authorize('delete', $statusPage);

        $statusPage->delete();

        return redirect()->route('status-pages.index')
            ->with('success', 'Status page deleted.');
    }

    public function public(string $slug): View
    {
        $statusPage = StatusPage::where('slug', $slug)
            ->where('is_public', true)
            ->with(['components.monitor.incidents' => function ($query) {
                $query->where('status', '!=', 'resolved')
                    ->orderBy('started_at', 'desc');
            }])
            ->firstOrFail();

        // Get recent incidents across all components
        $recentIncidents = collect();
        foreach ($statusPage->components as $component) {
            if ($component->monitor) {
                $recentIncidents = $recentIncidents->merge(
                    $component->monitor->incidents()
                        ->orderBy('started_at', 'desc')
                        ->take(5)
                        ->get()
                );
            }
        }

        $recentIncidents = $recentIncidents->sortByDesc('started_at')->take(10);

        return view('status-pages.public', compact('statusPage', 'recentIncidents'));
    }

    public function subscribe(Request $request, string $slug): RedirectResponse
    {
        $statusPage = StatusPage::where('slug', $slug)
            ->where('is_public', true)
            ->where('allow_subscriptions', true)
            ->firstOrFail();

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        // Check if already subscribed
        $existing = StatusPageSubscriber::where('status_page_id', $statusPage->id)
            ->where('email', $validated['email'])
            ->first();

        if ($existing) {
            if ($existing->is_verified) {
                return back()->with('info', 'You are already subscribed to this status page.');
            }
            // Resend verification
            $existing->update(['verification_token' => Str::random(64)]);
            // TODO: Send verification email
            return back()->with('success', 'Verification email resent. Please check your inbox.');
        }

        StatusPageSubscriber::create([
            'status_page_id' => $statusPage->id,
            'email' => $validated['email'],
            'verification_token' => Str::random(64),
            'is_verified' => false,
        ]);

        // TODO: Send verification email

        return back()->with('success', 'Please check your email to verify your subscription.');
    }
}
