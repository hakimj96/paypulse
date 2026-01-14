<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    {{-- Page header --}}
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="mt-1 text-sm text-gray-500">Monitor your API health at a glance</p>
    </div>

    {{-- Stats cards with loading state --}}
    <div x-data="{ loading: false }" x-init="setTimeout(() => loading = false, 0)" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        {{-- Total Monitors --}}
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Total Monitors</dt>
            <dd class="mt-1 flex items-baseline justify-between">
                <span class="text-3xl font-semibold tracking-tight text-gray-900">{{ $totalMonitors }}</span>
                <span class="inline-flex items-center rounded-full bg-primary-100 px-2.5 py-0.5 text-xs font-medium text-primary-800">
                    Active
                </span>
            </dd>
        </div>

        {{-- Uptime --}}
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Overall Uptime (24h)</dt>
            <dd class="mt-1 flex items-baseline justify-between">
                <span class="text-3xl font-semibold tracking-tight {{ $overallUptime >= 99 ? 'text-green-600' : ($overallUptime >= 95 ? 'text-yellow-600' : 'text-red-600') }}">
                    {{ number_format($overallUptime, 2) }}%
                </span>
                @if($overallUptime >= 99)
                    <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                        Excellent
                    </span>
                @elseif($overallUptime >= 95)
                    <span class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800">
                        Good
                    </span>
                @else
                    <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800">
                        Needs Attention
                    </span>
                @endif
            </dd>
        </div>

        {{-- Response Time --}}
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Avg Response Time</dt>
            <dd class="mt-1 flex items-baseline justify-between">
                <span class="text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($avgResponseTime) }}ms</span>
                @if($avgResponseTime <= 200)
                    <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                        Fast
                    </span>
                @elseif($avgResponseTime <= 500)
                    <span class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800">
                        Normal
                    </span>
                @else
                    <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800">
                        Slow
                    </span>
                @endif
            </dd>
        </div>

        {{-- Status Overview --}}
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Status Overview</dt>
            <dd class="mt-1 flex items-center gap-4">
                <div class="flex items-center">
                    <span class="inline-block h-3 w-3 rounded-full bg-green-500 mr-1.5"></span>
                    <span class="text-sm text-gray-600">{{ $upMonitors }} Up</span>
                </div>
                <div class="flex items-center">
                    <span class="inline-block h-3 w-3 rounded-full bg-red-500 mr-1.5"></span>
                    <span class="text-sm text-gray-600">{{ $downMonitors }} Down</span>
                </div>
                <div class="flex items-center">
                    <span class="inline-block h-3 w-3 rounded-full bg-yellow-500 mr-1.5"></span>
                    <span class="text-sm text-gray-600">{{ $degradedMonitors }} Degraded</span>
                </div>
            </dd>
        </div>
    </div>

    {{-- Active Incidents --}}
    @if($activeIncidents->count() > 0)
        <div class="mt-8">
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h2 class="text-lg font-semibold leading-6 text-gray-900">Active Incidents</h2>
                    <p class="mt-1 text-sm text-gray-500">Issues that need your attention</p>
                </div>
                <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <a href="{{ route('incidents.index', ['status' => 'active']) }}" class="text-sm font-semibold text-primary-600 hover:text-primary-500">
                        View all <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
            <div class="mt-4 flow-root">
                <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                            <table class="min-w-full divide-y divide-gray-300">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Monitor</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Cause</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Started</th>
                                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                            <span class="sr-only">Actions</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach($activeIncidents as $incident)
                                        <tr>
                                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                                <div class="flex items-center">
                                                    <div class="h-2.5 w-2.5 rounded-full bg-red-500 mr-2"></div>
                                                    <span class="font-medium text-gray-900">{{ $incident->monitor->name }}</span>
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm">
                                                <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium
                                                    {{ $incident->status === 'investigating' ? 'bg-red-100 text-red-700' : '' }}
                                                    {{ $incident->status === 'identified' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                                    {{ $incident->status === 'monitoring' ? 'bg-blue-100 text-blue-700' : '' }}">
                                                    {{ ucfirst($incident->status) }}
                                                </span>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ str_replace('_', ' ', ucfirst($incident->cause)) }}</td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $incident->started_at->diffForHumans() }}</td>
                                            <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                <a href="{{ route('incidents.show', $incident) }}" class="text-primary-600 hover:text-primary-900">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Recent Monitors --}}
    <div class="mt-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h2 class="text-lg font-semibold leading-6 text-gray-900">Recent Monitors</h2>
                <p class="mt-1 text-sm text-gray-500">Latest check results from your monitors</p>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <a href="{{ route('monitors.create') }}" class="block rounded-md bg-primary-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                    Add monitor
                </a>
            </div>
        </div>

        @if($recentMonitors->count() > 0)
            <div class="mt-4 flow-root">
                <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                            <table class="min-w-full divide-y divide-gray-300">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Monitor</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Response Time</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Uptime (24h)</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Last Check</th>
                                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                            <span class="sr-only">Actions</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach($recentMonitors as $monitor)
                                        <tr>
                                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                                <div class="flex items-center">
                                                    <div class="h-2.5 w-2.5 rounded-full mr-2
                                                        {{ $monitor->last_status === 'up' ? 'bg-green-500' : '' }}
                                                        {{ $monitor->last_status === 'down' ? 'bg-red-500' : '' }}
                                                        {{ $monitor->last_status === 'degraded' ? 'bg-yellow-500' : '' }}
                                                        {{ $monitor->last_status === 'unknown' ? 'bg-gray-400' : '' }}"></div>
                                                    <div>
                                                        <div class="font-medium text-gray-900">{{ $monitor->name }}</div>
                                                        <div class="text-gray-400 text-xs truncate max-w-xs">{{ $monitor->url }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm">
                                                <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium
                                                    {{ $monitor->last_status === 'up' ? 'bg-green-100 text-green-700' : '' }}
                                                    {{ $monitor->last_status === 'down' ? 'bg-red-100 text-red-700' : '' }}
                                                    {{ $monitor->last_status === 'degraded' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                                    {{ $monitor->last_status === 'unknown' ? 'bg-gray-100 text-gray-700' : '' }}">
                                                    {{ ucfirst($monitor->last_status) }}
                                                </span>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                {{ $monitor->last_response_time_ms ? $monitor->last_response_time_ms . 'ms' : '-' }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm">
                                                <span class="{{ ($monitor->uptime_24h ?? 100) >= 99 ? 'text-green-600' : (($monitor->uptime_24h ?? 100) >= 95 ? 'text-yellow-600' : 'text-red-600') }}">
                                                    {{ $monitor->uptime_24h ? number_format($monitor->uptime_24h, 2) . '%' : '-' }}
                                                </span>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                {{ $monitor->last_checked_at ? $monitor->last_checked_at->diffForHumans() : 'Never' }}
                                            </td>
                                            <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                <a href="{{ route('monitors.show', $monitor) }}" class="text-primary-600 hover:text-primary-900">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="mt-6 text-center rounded-lg border-2 border-dashed border-gray-300 p-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                </svg>
                <h3 class="mt-2 text-sm font-semibold text-gray-900">No monitors</h3>
                <p class="mt-1 text-sm text-gray-500">Get started by creating your first monitor.</p>
                <div class="mt-6">
                    <a href="{{ route('monitors.create') }}" class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                        <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                        </svg>
                        Add Monitor
                    </a>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
