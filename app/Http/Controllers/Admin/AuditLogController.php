<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = AuditLog::with(['organization', 'user'])
            ->orderBy('created_at', 'desc');

        // Filter by organization
        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->organization_id);
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', 'like', "%{$request->action}%");
        }

        // Filter by entity type
        if ($request->filled('entity_type')) {
            $query->where('entity_type', $request->entity_type);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(50)->withQueryString();

        // Get filter options
        $organizations = Organization::orderBy('name')->pluck('name', 'id');
        $users = User::orderBy('name')->pluck('name', 'id');
        $entityTypes = AuditLog::distinct()->pluck('entity_type')->filter()->sort();
        $actions = AuditLog::distinct()->pluck('action')->filter()->sort();

        return view('admin.audit-logs.index', compact(
            'logs',
            'organizations',
            'users',
            'entityTypes',
            'actions'
        ));
    }

    public function show(AuditLog $auditLog): View
    {
        $auditLog->load(['organization', 'user']);

        return view('admin.audit-logs.show', compact('auditLog'));
    }
}
