<?php

namespace App\Http\Controllers;

use App\Models\AlertChannel;
use App\Services\AlertDispatcher\AlertDispatcherManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AlertChannelController extends Controller
{
    public function index(): View
    {
        $alertChannels = AlertChannel::where('organization_id', Auth::user()->organization_id)
            ->orderBy('name')
            ->paginate(15);

        return view('alert-channels.index', compact('alertChannels'));
    }

    public function create(): View
    {
        return view('alert-channels.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:email,slack,telegram,webhook,sms'],
            'config' => ['required', 'array'],
            'is_enabled' => ['boolean'],
        ]);

        AlertChannel::create([
            'organization_id' => Auth::user()->organization_id,
            'name' => $validated['name'],
            'type' => $validated['type'],
            'config' => $validated['config'],
            'is_enabled' => $validated['is_enabled'] ?? true,
        ]);

        return redirect()->route('alert-channels.index')
            ->with('success', 'Alert channel created.');
    }

    public function show(AlertChannel $alertChannel): View
    {
        $this->authorize('view', $alertChannel);

        $alertChannel->load(['alertHistory' => function ($query) {
            $query->orderBy('created_at', 'desc')->take(20);
        }]);

        return view('alert-channels.show', compact('alertChannel'));
    }

    public function edit(AlertChannel $alertChannel): View
    {
        $this->authorize('update', $alertChannel);

        return view('alert-channels.edit', compact('alertChannel'));
    }

    public function update(Request $request, AlertChannel $alertChannel): RedirectResponse
    {
        $this->authorize('update', $alertChannel);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'config' => ['required', 'array'],
            'is_enabled' => ['boolean'],
        ]);

        $alertChannel->update([
            'name' => $validated['name'],
            'config' => $validated['config'],
            'is_enabled' => $validated['is_enabled'] ?? true,
        ]);

        return redirect()->route('alert-channels.show', $alertChannel)
            ->with('success', 'Alert channel updated.');
    }

    public function destroy(AlertChannel $alertChannel): RedirectResponse
    {
        $this->authorize('delete', $alertChannel);

        $alertChannel->delete();

        return redirect()->route('alert-channels.index')
            ->with('success', 'Alert channel deleted.');
    }

    public function test(AlertChannel $alertChannel, AlertDispatcherManager $dispatcher): RedirectResponse
    {
        $this->authorize('update', $alertChannel);

        try {
            $result = $dispatcher->sendTest($alertChannel, [
                'title' => 'Test Alert from PayPulse',
                'message' => 'This is a test notification to verify your alert channel configuration.',
            ]);

            if ($result->success) {
                return back()->with('success', 'Test alert sent successfully.');
            }

            return back()->with('error', 'Failed to send test alert: ' . $result->error);
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send test alert: ' . $e->getMessage());
        }
    }
}
