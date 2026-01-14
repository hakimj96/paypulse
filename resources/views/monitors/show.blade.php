<x-app-layout>
    <x-slot name="title">{{ $monitor->name }}</x-slot>

    {{-- Page header --}}
    <div class="mb-8">
        <div class="sm:flex sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('monitors.index') }}" class="text-gray-400 hover:text-gray-500">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                    </svg>
                </a>
                <div>
                    <div class="flex items-center gap-3">
                        <div class="h-3 w-3 rounded-full
                            {{ $monitor->is_paused ? 'bg-gray-400' : '' }}
                            {{ !$monitor->is_paused && $monitor->last_status === 'up' ? 'bg-green-500' : '' }}
                            {{ !$monitor->is_paused && $monitor->last_status === 'down' ? 'bg-red-500' : '' }}
                            {{ !$monitor->is_paused && $monitor->last_status === 'degraded' ? 'bg-yellow-500' : '' }}
                            {{ !$monitor->is_paused && $monitor->last_status === 'unknown' ? 'bg-gray-400' : '' }}"></div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $monitor->name }}</h1>
                        @if($monitor->is_paused)
                            <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">
                                Paused
                            </span>
                        @endif
                    </div>
                    <p class="mt-1 text-sm text-gray-500">{{ $monitor->url }}</p>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-3 sm:mt-0">
                <form method="POST" action="{{ route('monitors.check-now', $monitor) }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                        <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M15.312 11.424a5.5 5.5 0 01-9.201 2.466l-.312-.311h2.433a.75.75 0 000-1.5H3.989a.75.75 0 00-.75.75v4.242a.75.75 0 001.5 0v-2.43l.31.31a7 7 0 0011.712-3.138.75.75 0 00-1.449-.39zm1.23-3.723a.75.75 0 00.219-.53V2.929a.75.75 0 00-1.5 0V5.36l-.31-.31A7 7 0 003.239 8.188a.75.75 0 101.448.389A5.5 5.5 0 0113.89 6.11l.311.31h-2.432a.75.75 0 000 1.5h4.243a.75.75 0 00.53-.219z" clip-rule="evenodd" />
                        </svg>
                        Check Now
                    </button>
                </form>
                @if($monitor->is_paused)
                    <form method="POST" action="{{ route('monitors.resume', $monitor) }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">
                            Resume
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('monitors.pause', $monitor) }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center rounded-md bg-yellow-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-yellow-500">
                            Pause
                        </button>
                    </form>
                @endif
                <a href="{{ route('monitors.edit', $monitor) }}" class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                    Edit
                </a>
            </div>
        </div>
    </div>

    {{-- Stats cards --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Current Status</dt>
            <dd class="mt-1">
                <span class="inline-flex items-center rounded-md px-2.5 py-1 text-sm font-medium
                    {{ $monitor->is_paused ? 'bg-gray-100 text-gray-700' : '' }}
                    {{ !$monitor->is_paused && $monitor->last_status === 'up' ? 'bg-green-100 text-green-700' : '' }}
                    {{ !$monitor->is_paused && $monitor->last_status === 'down' ? 'bg-red-100 text-red-700' : '' }}
                    {{ !$monitor->is_paused && $monitor->last_status === 'degraded' ? 'bg-yellow-100 text-yellow-700' : '' }}
                    {{ !$monitor->is_paused && $monitor->last_status === 'unknown' ? 'bg-gray-100 text-gray-700' : '' }}">
                    {{ $monitor->is_paused ? 'Paused' : ucfirst($monitor->last_status) }}
                    @if(!$monitor->is_paused && $monitor->last_status_code)
                        ({{ $monitor->last_status_code }})
                    @endif
                </span>
            </dd>
        </div>

        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Response Time</dt>
            <dd class="mt-1 text-2xl font-semibold tracking-tight text-gray-900">
                {{ $monitor->last_response_time_ms ? $monitor->last_response_time_ms . 'ms' : '-' }}
            </dd>
        </div>

        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Uptime (24h / 7d / 30d)</dt>
            <dd class="mt-1 text-sm">
                <span class="{{ ($monitor->uptime_24h ?? 100) >= 99 ? 'text-green-600' : (($monitor->uptime_24h ?? 100) >= 95 ? 'text-yellow-600' : 'text-red-600') }} font-semibold">
                    {{ $monitor->uptime_24h ? number_format($monitor->uptime_24h, 2) . '%' : '-' }}
                </span>
                <span class="text-gray-400">/</span>
                <span class="text-gray-600">{{ $monitor->uptime_7d ? number_format($monitor->uptime_7d, 2) . '%' : '-' }}</span>
                <span class="text-gray-400">/</span>
                <span class="text-gray-600">{{ $monitor->uptime_30d ? number_format($monitor->uptime_30d, 2) . '%' : '-' }}</span>
            </dd>
        </div>

        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Last Checked</dt>
            <dd class="mt-1 text-sm text-gray-900">
                {{ $monitor->last_checked_at ? $monitor->last_checked_at->diffForHumans() : 'Never' }}
                @if($monitor->last_checked_at)
                    <div class="text-xs text-gray-400">{{ $monitor->last_checked_at->format('M d, Y H:i:s') }}</div>
                @endif
            </dd>
        </div>
    </div>

    {{-- Response time chart --}}
    <div class="mt-8 overflow-hidden rounded-lg bg-white shadow">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Response Time (Last 24 Hours)</h3>
                @if($responseTimeData->count() > 0)
                    <div class="flex items-center gap-4 text-sm">
                        <span class="text-gray-500">Avg: <span class="font-medium text-gray-900">{{ round($responseTimeData->avg('value')) }}ms</span></span>
                        <span class="text-gray-500">Max: <span class="font-medium text-gray-900">{{ $responseTimeData->max('value') }}ms</span></span>
                        <span class="text-gray-500">Min: <span class="font-medium text-gray-900">{{ $responseTimeData->min('value') }}ms</span></span>
                    </div>
                @endif
            </div>
            <div class="mt-4 h-64">
                @if($responseTimeData->count() > 0)
                    <canvas id="responseTimeChart"></canvas>
                @else
                    <div class="h-full flex items-center justify-center bg-gray-50 rounded-lg">
                        <p class="text-gray-400">No data available yet</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Uptime history bars --}}
    <div class="mt-8 overflow-hidden rounded-lg bg-white shadow">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-base font-semibold leading-6 text-gray-900">Uptime History (Last 30 Days)</h3>
            <div class="mt-4">
                <div class="flex items-center gap-0.5" x-data="{ hoveredDay: null }">
                    @php
                        $dailyStats = $monitor->dailyStatistics()
                            ->where('date', '>=', now()->subDays(30))
                            ->orderBy('date')
                            ->get()
                            ->keyBy(fn($s) => $s->date->format('Y-m-d'));
                    @endphp
                    @for($i = 29; $i >= 0; $i--)
                        @php
                            $date = now()->subDays($i);
                            $dateKey = $date->format('Y-m-d');
                            $stat = $dailyStats->get($dateKey);
                            $uptime = $stat?->uptime_percentage ?? null;
                        @endphp
                        <div class="flex-1 group relative">
                            <div class="h-8 rounded-sm cursor-pointer transition-transform hover:scale-110
                                @if($uptime === null) bg-gray-200
                                @elseif($uptime >= 99.9) bg-green-500
                                @elseif($uptime >= 99) bg-green-400
                                @elseif($uptime >= 95) bg-yellow-400
                                @elseif($uptime >= 90) bg-orange-400
                                @else bg-red-500
                                @endif"
                                @mouseenter="hoveredDay = '{{ $dateKey }}'"
                                @mouseleave="hoveredDay = null">
                            </div>
                            <div x-show="hoveredDay === '{{ $dateKey }}'" x-cloak
                                 class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 bg-gray-900 text-white text-xs rounded whitespace-nowrap z-10">
                                {{ $date->format('M d') }}: {{ $uptime !== null ? number_format($uptime, 2) . '%' : 'No data' }}
                            </div>
                        </div>
                    @endfor
                </div>
                <div class="mt-2 flex items-center justify-between text-xs text-gray-500">
                    <span>30 days ago</span>
                    <div class="flex items-center gap-4">
                        <span class="flex items-center gap-1"><span class="w-3 h-3 bg-green-500 rounded-sm"></span> 99.9%+</span>
                        <span class="flex items-center gap-1"><span class="w-3 h-3 bg-yellow-400 rounded-sm"></span> 95-99%</span>
                        <span class="flex items-center gap-1"><span class="w-3 h-3 bg-red-500 rounded-sm"></span> &lt;90%</span>
                        <span class="flex items-center gap-1"><span class="w-3 h-3 bg-gray-200 rounded-sm"></span> No data</span>
                    </div>
                    <span>Today</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Monitor details --}}
    <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-2">
        {{-- Configuration --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Configuration</h3>
                <dl class="mt-4 divide-y divide-gray-100">
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Type</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ strtoupper($monitor->type) }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Method</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $monitor->method }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Check Interval</dt>
                        <dd class="col-span-2 text-sm text-gray-900">Every {{ $monitor->check_interval_seconds / 60 }} minutes</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Timeout</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $monitor->timeout_seconds }} seconds</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Regions</dt>
                        <dd class="col-span-2 text-sm text-gray-900">
                            @foreach($monitor->regions as $region)
                                <span class="inline-flex items-center rounded bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600 mr-1">
                                    {{ strtoupper($region) }}
                                </span>
                            @endforeach
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">SSL Verification</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $monitor->verify_ssl ? 'Enabled' : 'Disabled' }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Expected Status</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ implode(', ', $monitor->expected_status_codes ?? [200, 201, 204]) }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Recent Incidents --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Recent Incidents</h3>
                    @if($monitor->incidents->count() > 0)
                        <a href="{{ route('incidents.index', ['monitor_id' => $monitor->id]) }}" class="text-sm text-primary-600 hover:text-primary-500">View all</a>
                    @endif
                </div>
                @if($monitor->incidents->count() > 0)
                    <ul class="mt-4 divide-y divide-gray-100">
                        @foreach($monitor->incidents->take(5) as $incident)
                            <li class="py-3">
                                <a href="{{ route('incidents.show', $incident) }}" class="flex items-center justify-between hover:bg-gray-50 -mx-2 px-2 py-1 rounded">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $incident->cause)) }}</p>
                                        <p class="text-xs text-gray-500">{{ $incident->started_at->format('M d, Y H:i') }}</p>
                                    </div>
                                    <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium
                                        {{ $incident->status === 'resolved' ? 'bg-green-100 text-green-700' : '' }}
                                        {{ $incident->status === 'investigating' ? 'bg-red-100 text-red-700' : '' }}
                                        {{ $incident->status === 'identified' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                        {{ $incident->status === 'monitoring' ? 'bg-blue-100 text-blue-700' : '' }}">
                                        {{ ucfirst($incident->status) }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-4 text-sm text-gray-500">No incidents recorded</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Recent Checks --}}
    <div class="mt-8 overflow-hidden rounded-lg bg-white shadow">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-base font-semibold leading-6 text-gray-900">Recent Checks</h3>
            @if($recentChecks->count() > 0)
                <div class="mt-4 flow-root">
                    <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                            <table class="min-w-full divide-y divide-gray-300">
                                <thead>
                                    <tr>
                                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Time</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Response Time</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Region</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Details</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($recentChecks->take(20) as $check)
                                        <tr>
                                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-900 sm:pl-0">
                                                {{ $check->checked_at->format('M d, H:i:s') }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm">
                                                <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium
                                                    {{ $check->status === 'up' ? 'bg-green-100 text-green-700' : '' }}
                                                    {{ $check->status === 'down' ? 'bg-red-100 text-red-700' : '' }}
                                                    {{ $check->status === 'degraded' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                                                    {{ ucfirst($check->status) }}
                                                    @if($check->status_code)
                                                        ({{ $check->status_code }})
                                                    @endif
                                                </span>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                {{ $check->response_time_ms ? $check->response_time_ms . 'ms' : '-' }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                {{ strtoupper($check->region) }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                @if($check->error_message)
                                                    <span class="text-red-600">{{ Str::limit($check->error_message, 50) }}</span>
                                                @else
                                                    <span class="text-green-600">OK</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <p class="mt-4 text-sm text-gray-500">No checks recorded yet</p>
            @endif
        </div>
    </div>
    @if($responseTimeData->count() > 0)
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('responseTimeChart').getContext('2d');
            const chartData = @json($responseTimeData);

            const labels = chartData.map(d => d.time);
            const values = chartData.map(d => d.value);
            const statuses = chartData.map(d => d.status);

            // Create gradient
            const gradient = ctx.createLinearGradient(0, 0, 0, 250);
            gradient.addColorStop(0, 'rgba(79, 70, 229, 0.3)');
            gradient.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Response Time (ms)',
                        data: values,
                        borderColor: 'rgb(79, 70, 229)',
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.3,
                        borderWidth: 2,
                        pointRadius: 0,
                        pointHoverRadius: 4,
                        pointBackgroundColor: function(context) {
                            const index = context.dataIndex;
                            const status = statuses[index];
                            return status === 'up' ? '#22c55e' : status === 'down' ? '#ef4444' : '#eab308';
                        },
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                    plugins: {
                        legend: {
                            display: false,
                        },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.9)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            padding: 12,
                            displayColors: false,
                            callbacks: {
                                title: function(tooltipItems) {
                                    return tooltipItems[0].label;
                                },
                                label: function(context) {
                                    const status = statuses[context.dataIndex];
                                    const statusText = status.charAt(0).toUpperCase() + status.slice(1);
                                    return [
                                        `Response: ${context.parsed.y}ms`,
                                        `Status: ${statusText}`
                                    ];
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            display: true,
                            grid: {
                                display: false,
                            },
                            ticks: {
                                maxTicksLimit: 12,
                                color: '#9ca3af',
                                font: {
                                    size: 11,
                                }
                            }
                        },
                        y: {
                            display: true,
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(156, 163, 175, 0.2)',
                            },
                            ticks: {
                                color: '#9ca3af',
                                font: {
                                    size: 11,
                                },
                                callback: function(value) {
                                    return value + 'ms';
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
    @endpush
    @endif
</x-app-layout>
