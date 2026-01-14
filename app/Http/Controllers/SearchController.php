<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Monitor;
use App\Models\StatusPage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $query = $request->input('q', '');

        if (strlen($query) < 2) {
            return response()->json([
                'results' => [],
                'message' => 'Query must be at least 2 characters',
            ]);
        }

        $organizationId = Auth::user()->organization_id;

        // Search monitors
        $monitors = Monitor::where('organization_id', $organizationId)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('url', 'like', "%{$query}%");
            })
            ->limit(5)
            ->get()
            ->map(fn($monitor) => [
                'id' => $monitor->id,
                'type' => 'monitor',
                'title' => $monitor->name,
                'subtitle' => $monitor->url,
                'status' => $monitor->last_status,
                'url' => route('monitors.show', $monitor),
                'icon' => 'shield-check',
            ]);

        // Search incidents
        $incidents = Incident::whereHas('monitor', function ($q) use ($organizationId) {
            $q->where('organization_id', $organizationId);
        })
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('cause', 'like', "%{$query}%");
            })
            ->with('monitor:id,name')
            ->limit(5)
            ->get()
            ->map(fn($incident) => [
                'id' => $incident->id,
                'type' => 'incident',
                'title' => $incident->title ?? "Incident #{$incident->id}",
                'subtitle' => $incident->monitor->name . ' - ' . ucfirst($incident->status),
                'status' => $incident->status,
                'url' => route('incidents.show', $incident),
                'icon' => 'exclamation-triangle',
            ]);

        // Search status pages
        $statusPages = StatusPage::where('organization_id', $organizationId)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('slug', 'like', "%{$query}%");
            })
            ->limit(3)
            ->get()
            ->map(fn($page) => [
                'id' => $page->id,
                'type' => 'status_page',
                'title' => $page->name,
                'subtitle' => $page->slug,
                'status' => $page->is_public ? 'public' : 'private',
                'url' => route('status-pages.show', $page),
                'icon' => 'globe-alt',
            ]);

        $results = collect()
            ->merge($monitors)
            ->merge($incidents)
            ->merge($statusPages)
            ->take(10);

        return response()->json([
            'results' => $results,
            'query' => $query,
            'total' => $results->count(),
        ]);
    }
}
