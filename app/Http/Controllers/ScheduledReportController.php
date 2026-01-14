<?php

namespace App\Http\Controllers;

use App\Models\Monitor;
use App\Models\ScheduledReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ScheduledReportController extends Controller
{
    public function index(): View
    {
        $reports = ScheduledReport::where('organization_id', Auth::user()->organization_id)
            ->with('creator')
            ->orderBy('name')
            ->get();

        return view('reports.index', compact('reports'));
    }

    public function create(): View
    {
        $monitors = Monitor::where('organization_id', Auth::user()->organization_id)
            ->orderBy('name')
            ->get();

        return view('reports.create', compact('monitors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'frequency' => ['required', 'in:daily,weekly,monthly'],
            'day_of_week' => ['required_if:frequency,weekly', 'nullable', 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday'],
            'day_of_month' => ['required_if:frequency,monthly', 'nullable', 'integer', 'min:1', 'max:28'],
            'time_of_day' => ['required', 'date_format:H:i'],
            'timezone' => ['required', 'string'],
            'report_type' => ['required', 'array', 'min:1'],
            'report_type.*' => ['in:all,uptime,incidents,response_time'],
            'monitor_ids' => ['nullable', 'array'],
            'monitor_ids.*' => ['exists:monitors,id'],
            'recipients' => ['required', 'array', 'min:1'],
            'recipients.*' => ['email'],
            'format' => ['required', 'in:pdf,csv,html'],
        ]);

        $validated['organization_id'] = Auth::user()->organization_id;
        $validated['created_by'] = Auth::id();
        $validated['is_active'] = true;

        $report = ScheduledReport::create($validated);
        $report->calculateNextScheduledAt();

        return redirect()->route('reports.index')
            ->with('success', 'Scheduled report created successfully.');
    }

    public function edit(ScheduledReport $report): View
    {
        $this->authorize('update', $report);

        $monitors = Monitor::where('organization_id', Auth::user()->organization_id)
            ->orderBy('name')
            ->get();

        return view('reports.edit', compact('report', 'monitors'));
    }

    public function update(Request $request, ScheduledReport $report): RedirectResponse
    {
        $this->authorize('update', $report);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'frequency' => ['required', 'in:daily,weekly,monthly'],
            'day_of_week' => ['required_if:frequency,weekly', 'nullable', 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday'],
            'day_of_month' => ['required_if:frequency,monthly', 'nullable', 'integer', 'min:1', 'max:28'],
            'time_of_day' => ['required', 'date_format:H:i'],
            'timezone' => ['required', 'string'],
            'report_type' => ['required', 'array', 'min:1'],
            'report_type.*' => ['in:all,uptime,incidents,response_time'],
            'monitor_ids' => ['nullable', 'array'],
            'monitor_ids.*' => ['exists:monitors,id'],
            'recipients' => ['required', 'array', 'min:1'],
            'recipients.*' => ['email'],
            'format' => ['required', 'in:pdf,csv,html'],
            'is_active' => ['boolean'],
        ]);

        $report->update($validated);
        $report->calculateNextScheduledAt();

        return redirect()->route('reports.index')
            ->with('success', 'Scheduled report updated successfully.');
    }

    public function destroy(ScheduledReport $report): RedirectResponse
    {
        $this->authorize('delete', $report);

        $report->delete();

        return redirect()->route('reports.index')
            ->with('success', 'Scheduled report deleted.');
    }

    public function toggle(ScheduledReport $report): RedirectResponse
    {
        $this->authorize('update', $report);

        $report->update(['is_active' => !$report->is_active]);

        if ($report->is_active) {
            $report->calculateNextScheduledAt();
        }

        return back()->with('success', $report->is_active ? 'Report enabled.' : 'Report disabled.');
    }
}
