<x-app-layout>
    <x-slot name="title">Analytics & Reports</x-slot>

    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Analytics & Reports</h1>
                <p class="mt-1 text-sm text-gray-500">Monitor performance metrics and trends</p>
            </div>
            <div class="flex items-center gap-4">
                {{-- Period selector --}}
                <form method="GET" action="{{ route('analytics.index') }}" class="flex items-center gap-2">
                    <select name="period" onchange="this.form.submit()" class="rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        <option value="24h" {{ $period === '24h' ? 'selected' : '' }}>Last 24 hours</option>
                        <option value="7d" {{ $period === '7d' ? 'selected' : '' }}>Last 7 days</option>
                        <option value="30d" {{ $period === '30d' ? 'selected' : '' }}>Last 30 days</option>
                        <option value="90d" {{ $period === '90d' ? 'selected' : '' }}>Last 90 days</option>
                    </select>
                </form>
                {{-- Export button --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" type="button" class="inline-flex items-center gap-2 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Export
                    </button>
                    <div x-show="open" @click.away="open = false" class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5">
                        <a href="{{ route('analytics.export', ['period' => $period, 'format' => 'csv']) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Export as CSV</a>
                        <a href="{{ route('analytics.export', ['period' => $period, 'format' => 'json']) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Export as JSON</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Overview Stats --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Monitors</dt>
                            <dd class="text-2xl font-semibold text-gray-900">{{ $totalMonitors }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 {{ $avgUptime >= 99 ? 'text-green-400' : ($avgUptime >= 95 ? 'text-yellow-400' : 'text-red-400') }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Average Uptime</dt>
                            <dd class="text-2xl font-semibold {{ $avgUptime >= 99 ? 'text-green-600' : ($avgUptime >= 95 ? 'text-yellow-600' : 'text-red-600') }}">{{ number_format($avgUptime, 2) }}%</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Avg Response Time</dt>
                            <dd class="text-2xl font-semibold text-gray-900">{{ number_format($avgResponseTime, 0) }}ms</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Checks Performed</dt>
                            <dd class="text-2xl font-semibold text-gray-900">{{ number_format($checksPerformed) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Incident Stats --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 mb-8">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Incidents</p>
                        <p class="mt-1 text-3xl font-semibold text-gray-900">{{ $totalIncidents }}</p>
                    </div>
                    <div class="p-3 bg-red-50 rounded-full">
                        <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-green-600 font-medium">{{ $resolvedIncidents }} resolved</span>
                    <span class="mx-2 text-gray-300">|</span>
                    <span class="text-red-600 font-medium">{{ $activeIncidents }} active</span>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Mean Time to Resolution</p>
                        <p class="mt-1 text-3xl font-semibold text-gray-900">
                            @if($mttr >= 60)
                                {{ number_format($mttr / 60, 1) }}h
                            @else
                                {{ number_format($mttr, 0) }}m
                            @endif
                        </p>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-full">
                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-sm text-gray-500">Average time to resolve incidents</p>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <p class="text-sm font-medium text-gray-500 mb-4">Monitor Status Distribution</p>
                <div class="flex items-center gap-4">
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs text-gray-500">Up</span>
                            <span class="text-xs font-medium text-green-600">{{ $statusDistribution['up'] }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: {{ $totalMonitors > 0 ? ($statusDistribution['up'] / $totalMonitors) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs text-gray-500">Down</span>
                            <span class="text-xs font-medium text-red-600">{{ $statusDistribution['down'] }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-red-500 h-2 rounded-full" style="width: {{ $totalMonitors > 0 ? ($statusDistribution['down'] / $totalMonitors) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 mb-8">
        {{-- Response Time Trend --}}
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900 mb-4">Response Time Trend</h3>
                @if($responseTimeTrend->count() > 0)
                    <div class="h-64" x-data="responseTimeChart()" x-init="init()">
                        <canvas id="responseTimeChart"></canvas>
                    </div>
                @else
                    <div class="h-64 flex items-center justify-center">
                        <p class="text-sm text-gray-500">No data available for this period</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Uptime Trend --}}
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900 mb-4">Uptime Trend</h3>
                @if($uptimeTrend->count() > 0)
                    <div class="h-64" x-data="uptimeChart()" x-init="init()">
                        <canvas id="uptimeChart"></canvas>
                    </div>
                @else
                    <div class="h-64 flex items-center justify-center">
                        <p class="text-sm text-gray-500">No data available for this period</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- Slowest Monitors --}}
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Slowest Monitors</h3>
                <p class="mt-1 text-sm text-gray-500">Monitors with highest response times</p>
                @if($slowestMonitors->count() > 0)
                    <ul class="mt-4 divide-y divide-gray-100">
                        @foreach($slowestMonitors as $monitor)
                            <li class="py-3 flex items-center justify-between">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="h-2 w-2 rounded-full {{ $monitor->status === 'up' ? 'bg-green-500' : ($monitor->status === 'down' ? 'bg-red-500' : 'bg-gray-400') }}"></div>
                                    <a href="{{ route('monitors.show', $monitor) }}" class="text-sm font-medium text-gray-900 truncate hover:text-primary-600">
                                        {{ $monitor->name }}
                                    </a>
                                </div>
                                <span class="text-sm font-medium {{ $monitor->last_response_time_ms > 1000 ? 'text-red-600' : ($monitor->last_response_time_ms > 500 ? 'text-yellow-600' : 'text-gray-900') }}">
                                    {{ number_format($monitor->last_response_time_ms, 0) }}ms
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-4 text-sm text-gray-500">No monitors with response time data</p>
                @endif
            </div>
        </div>

        {{-- Monitors with Most Incidents --}}
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Most Incidents</h3>
                <p class="mt-1 text-sm text-gray-500">Monitors requiring attention</p>
                @if($monitorsWithMostIncidents->where('incidents_count', '>', 0)->count() > 0)
                    <ul class="mt-4 divide-y divide-gray-100">
                        @foreach($monitorsWithMostIncidents->where('incidents_count', '>', 0) as $monitor)
                            <li class="py-3 flex items-center justify-between">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="h-2 w-2 rounded-full {{ $monitor->status === 'up' ? 'bg-green-500' : ($monitor->status === 'down' ? 'bg-red-500' : 'bg-gray-400') }}"></div>
                                    <a href="{{ route('monitors.show', $monitor) }}" class="text-sm font-medium text-gray-900 truncate hover:text-primary-600">
                                        {{ $monitor->name }}
                                    </a>
                                </div>
                                <span class="inline-flex items-center rounded-md bg-red-100 px-2 py-1 text-xs font-medium text-red-700">
                                    {{ $monitor->incidents_count }} incidents
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="mt-4 text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">No incidents in this period</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function responseTimeChart() {
            return {
                init() {
                    const ctx = document.getElementById('responseTimeChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: @json($responseTimeTrend->pluck('date')),
                            datasets: [{
                                label: 'Avg Response Time (ms)',
                                data: @json($responseTimeTrend->pluck('avg_response_time')),
                                borderColor: 'rgb(59, 130, 246)',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                fill: true,
                                tension: 0.3
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return value + 'ms';
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            }
        }

        function uptimeChart() {
            return {
                init() {
                    const ctx = document.getElementById('uptimeChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: @json($uptimeTrend->pluck('date')),
                            datasets: [{
                                label: 'Uptime %',
                                data: @json($uptimeTrend->pluck('uptime_percentage')),
                                borderColor: 'rgb(34, 197, 94)',
                                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                                fill: true,
                                tension: 0.3
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    min: 90,
                                    max: 100,
                                    ticks: {
                                        callback: function(value) {
                                            return value + '%';
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
