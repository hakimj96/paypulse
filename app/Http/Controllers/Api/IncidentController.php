<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Models\IncidentUpdate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IncidentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $organization = $request->user()->organization;

        $incidents = Incident::whereHas('monitor', function ($query) use ($organization) {
            $query->where('organization_id', $organization->id);
        })
            ->with(['monitor:id,uuid,name,url', 'acknowledgedByUser:id,name'])
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->monitor_id, fn ($q, $id) => $q->where('monitor_id', $id))
            ->when($request->active, fn ($q) => $q->active())
            ->when($request->resolved, fn ($q) => $q->resolved())
            ->orderBy('started_at', 'desc')
            ->paginate($request->per_page ?? 15);

        return response()->json($incidents);
    }

    public function show(Request $request, Incident $incident): JsonResponse
    {
        $organization = $request->user()->organization;

        if ($incident->monitor->organization_id !== $organization->id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $incident->load([
            'monitor:id,uuid,name,url,type',
            'updates.user:id,name',
            'acknowledgedByUser:id,name',
            'startedCheck',
            'resolvedCheck',
        ]);

        return response()->json(['data' => $incident]);
    }

    public function acknowledge(Request $request, Incident $incident): JsonResponse
    {
        $organization = $request->user()->organization;

        if ($incident->monitor->organization_id !== $organization->id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        if ($incident->isResolved()) {
            return response()->json(['message' => 'Incident is already resolved'], 422);
        }

        if ($incident->isAcknowledged()) {
            return response()->json(['message' => 'Incident is already acknowledged'], 422);
        }

        $incident->acknowledge($request->user());

        // Create update
        IncidentUpdate::create([
            'incident_id' => $incident->id,
            'user_id' => $request->user()->id,
            'status' => 'identified',
            'message' => 'Incident acknowledged',
            'is_public' => false,
        ]);

        return response()->json([
            'message' => 'Incident acknowledged',
            'data' => $incident->fresh(),
        ]);
    }

    public function resolve(Request $request, Incident $incident): JsonResponse
    {
        $organization = $request->user()->organization;

        if ($incident->monitor->organization_id !== $organization->id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        if ($incident->isResolved()) {
            return response()->json(['message' => 'Incident is already resolved'], 422);
        }

        $request->validate([
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $incident->resolve();

        // Create update
        IncidentUpdate::create([
            'incident_id' => $incident->id,
            'user_id' => $request->user()->id,
            'status' => 'resolved',
            'message' => $request->message ?? 'Incident manually resolved',
            'is_public' => true,
        ]);

        return response()->json([
            'message' => 'Incident resolved',
            'data' => $incident->fresh(),
        ]);
    }

    public function update(Request $request, Incident $incident): JsonResponse
    {
        $organization = $request->user()->organization;

        if ($incident->monitor->organization_id !== $organization->id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['investigating', 'identified', 'monitoring', 'resolved'])],
            'message' => ['required', 'string', 'max:1000'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        // Update incident status
        $incident->update(['status' => $validated['status']]);

        if ($validated['status'] === 'resolved') {
            $incident->update(['resolved_at' => now()]);
        }

        // Create update
        $update = IncidentUpdate::create([
            'incident_id' => $incident->id,
            'user_id' => $request->user()->id,
            'status' => $validated['status'],
            'message' => $validated['message'],
            'is_public' => $validated['is_public'] ?? true,
        ]);

        return response()->json([
            'message' => 'Incident updated',
            'data' => [
                'incident' => $incident->fresh(),
                'update' => $update,
            ],
        ]);
    }

    public function updates(Request $request, Incident $incident): JsonResponse
    {
        $organization = $request->user()->organization;

        if ($incident->monitor->organization_id !== $organization->id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $updates = $incident->updates()
            ->with('user:id,name')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['data' => $updates]);
    }
}
