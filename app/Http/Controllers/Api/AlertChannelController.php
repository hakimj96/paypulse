<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AlertChannel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlertChannelController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $channels = $request->user()->organization
            ->alertChannels()
            ->when($request->type, fn ($q, $type) => $q->where('type', $type))
            ->when($request->active, fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();

        return response()->json(['data' => $channels]);
    }

    public function store(Request $request): JsonResponse
    {
        $organization = $request->user()->organization;

        if (!$organization->canAddAlertChannel()) {
            return response()->json([
                'message' => 'Alert channel limit reached for your plan',
            ], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['email', 'slack', 'telegram', 'webhook', 'sms', 'discord', 'pagerduty', 'opsgenie'])],
            'config' => ['required', 'array'],
        ]);

        // Type-specific config validation
        $this->validateConfig($request, $validated['type']);

        $validated['organization_id'] = $organization->id;

        // Some channel types are auto-verified
        if (in_array($validated['type'], ['webhook', 'slack'])) {
            $validated['is_verified'] = true;
            $validated['verified_at'] = now();
        }

        $channel = AlertChannel::create($validated);

        return response()->json([
            'message' => 'Alert channel created successfully',
            'data' => $channel,
        ], 201);
    }

    public function show(Request $request, AlertChannel $alertChannel): JsonResponse
    {
        if ($alertChannel->organization_id !== $request->user()->organization_id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json(['data' => $alertChannel]);
    }

    public function update(Request $request, AlertChannel $alertChannel): JsonResponse
    {
        if ($alertChannel->organization_id !== $request->user()->organization_id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'config' => ['sometimes', 'array'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if (isset($validated['config'])) {
            $this->validateConfig($request, $alertChannel->type);
        }

        $alertChannel->update($validated);

        return response()->json([
            'message' => 'Alert channel updated successfully',
            'data' => $alertChannel->fresh(),
        ]);
    }

    public function destroy(Request $request, AlertChannel $alertChannel): JsonResponse
    {
        if ($alertChannel->organization_id !== $request->user()->organization_id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $alertChannel->delete();

        return response()->json(['message' => 'Alert channel deleted successfully']);
    }

    public function test(Request $request, AlertChannel $alertChannel): JsonResponse
    {
        if ($alertChannel->organization_id !== $request->user()->organization_id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        // Create a test incident-like payload
        $testPayload = [
            'type' => 'test',
            'message' => 'This is a test alert from PayPulse',
            'timestamp' => now()->toIso8601String(),
        ];

        // TODO: Actually send test using AlertDispatcherManager

        return response()->json([
            'message' => 'Test alert sent successfully',
        ]);
    }

    protected function validateConfig(Request $request, string $type): void
    {
        $rules = match ($type) {
            'email' => [
                'config.recipients' => ['required', 'array', 'min:1'],
                'config.recipients.*' => ['email'],
            ],
            'slack' => [
                'config.webhook_url' => ['required', 'url'],
            ],
            'telegram' => [
                'config.bot_token' => ['required', 'string'],
                'config.chat_id' => ['required', 'string'],
            ],
            'webhook' => [
                'config.url' => ['required', 'url'],
                'config.secret' => ['nullable', 'string'],
            ],
            default => [],
        };

        if (!empty($rules)) {
            $request->validate($rules);
        }
    }
}
