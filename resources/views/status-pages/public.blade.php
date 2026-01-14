<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $statusPage->name }} - Status</title>
    @if($statusPage->favicon_url)
        <link rel="icon" href="{{ $statusPage->favicon_url }}">
    @endif
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
    @if($statusPage->custom_css)
        <style>{{ $statusPage->custom_css }}</style>
    @endif
    <style>
        :root {
            --status-primary: {{ $statusPage->primary_color ?? '#0066FF' }};
        }
    </style>
</head>
<body class="min-h-full bg-gray-50 font-sans antialiased">
    @if($statusPage->custom_header)
        {!! $statusPage->custom_header !!}
    @endif

    <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="text-center">
            @if($statusPage->logo_url)
                <img src="{{ $statusPage->logo_url }}" alt="{{ $statusPage->name }}" class="mx-auto h-12 w-auto">
            @else
                <h1 class="text-3xl font-bold text-gray-900">{{ $statusPage->name }}</h1>
            @endif
        </div>

        {{-- Overall Status --}}
        @php
            $allOperational = $statusPage->components->every(fn($c) => $c->monitor?->last_status === 'up' || !$c->monitor);
            $hasIncidents = $recentIncidents->where('status', '!=', 'resolved')->count() > 0;
        @endphp

        <div class="mt-8 rounded-lg p-6 text-center
            {{ $allOperational && !$hasIncidents ? 'bg-green-500' : ($hasIncidents ? 'bg-red-500' : 'bg-yellow-500') }}">
            <div class="flex items-center justify-center gap-3">
                @if($allOperational && !$hasIncidents)
                    <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-xl font-semibold text-white">All Systems Operational</span>
                @elseif($hasIncidents)
                    <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                    <span class="text-xl font-semibold text-white">Active Incident</span>
                @else
                    <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <span class="text-xl font-semibold text-white">Partial Outage</span>
                @endif
            </div>
        </div>

        {{-- Components --}}
        @if($statusPage->components->count() > 0)
            <div class="mt-8">
                <h2 class="text-lg font-semibold text-gray-900">Services</h2>
                <div class="mt-4 divide-y divide-gray-200 rounded-lg bg-white shadow">
                    @foreach($statusPage->components->sortBy('sort_order') as $component)
                        <div class="flex items-center justify-between px-4 py-4 sm:px-6">
                            <div class="flex items-center gap-3">
                                <div class="h-2.5 w-2.5 rounded-full
                                    {{ $component->monitor?->last_status === 'up' ? 'bg-green-500' : '' }}
                                    {{ $component->monitor?->last_status === 'down' ? 'bg-red-500' : '' }}
                                    {{ $component->monitor?->last_status === 'degraded' ? 'bg-yellow-500' : '' }}
                                    {{ !$component->monitor || $component->monitor?->last_status === 'unknown' ? 'bg-gray-400' : '' }}"></div>
                                <span class="text-sm font-medium text-gray-900">{{ $component->name }}</span>
                            </div>
                            <div class="flex items-center gap-4 text-sm">
                                @if($statusPage->show_uptime && $component->monitor?->uptime_30d)
                                    <span class="text-gray-500">{{ number_format($component->monitor->uptime_30d, 2) }}% uptime</span>
                                @endif
                                <span class="font-medium
                                    {{ $component->monitor?->last_status === 'up' ? 'text-green-600' : '' }}
                                    {{ $component->monitor?->last_status === 'down' ? 'text-red-600' : '' }}
                                    {{ $component->monitor?->last_status === 'degraded' ? 'text-yellow-600' : '' }}
                                    {{ !$component->monitor || $component->monitor?->last_status === 'unknown' ? 'text-gray-500' : '' }}">
                                    {{ $component->monitor ? ucfirst($component->monitor->last_status) : 'Unknown' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Recent Incidents --}}
        @if($recentIncidents->count() > 0)
            <div class="mt-8">
                <h2 class="text-lg font-semibold text-gray-900">Recent Incidents</h2>
                <div class="mt-4 space-y-4">
                    @foreach($recentIncidents as $incident)
                        <div class="rounded-lg bg-white p-4 shadow">
                            <div class="flex items-center justify-between">
                                <h3 class="font-medium text-gray-900">
                                    {{ $incident->title ?? ucfirst(str_replace('_', ' ', $incident->cause)) }}
                                </h3>
                                <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium
                                    {{ $incident->status === 'resolved' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $incident->status === 'investigating' ? 'bg-red-100 text-red-700' : '' }}
                                    {{ $incident->status === 'identified' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                    {{ $incident->status === 'monitoring' ? 'bg-blue-100 text-blue-700' : '' }}">
                                    {{ ucfirst($incident->status) }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">
                                {{ $incident->started_at->format('M d, Y H:i') }}
                                @if($incident->resolved_at)
                                    - Resolved {{ $incident->resolved_at->format('M d, Y H:i') }}
                                @endif
                            </p>
                            @if($incident->updates->where('is_public', true)->count() > 0)
                                <div class="mt-3 border-t border-gray-100 pt-3">
                                    @foreach($incident->updates->where('is_public', true)->sortByDesc('created_at')->take(3) as $update)
                                        <div class="flex gap-2 text-sm {{ !$loop->first ? 'mt-2' : '' }}">
                                            <span class="font-medium text-gray-700">{{ ucfirst($update->status) }}:</span>
                                            <span class="text-gray-600">{{ $update->message }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Subscribe --}}
        @if($statusPage->allow_subscriptions)
            <div class="mt-8">
                <div class="rounded-lg bg-white p-6 shadow">
                    <h2 class="text-lg font-semibold text-gray-900">Subscribe to Updates</h2>
                    <p class="mt-1 text-sm text-gray-500">Get notified when incidents occur or are resolved.</p>

                    @if(session('success'))
                        <div class="mt-4 rounded-md bg-green-50 p-4">
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="mt-4 rounded-md bg-blue-50 p-4">
                            <p class="text-sm text-blue-700">{{ session('info') }}</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('status.subscribe', $statusPage->slug) }}" class="mt-4 flex gap-3">
                        @csrf
                        <input type="email" name="email" required placeholder="Enter your email"
                               class="flex-1 rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6"
                               style="--tw-ring-color: var(--status-primary)">
                        <button type="submit"
                                class="rounded-md px-4 py-2 text-sm font-semibold text-white shadow-sm"
                                style="background-color: var(--status-primary)">
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Footer --}}
        <div class="mt-12 text-center text-sm text-gray-500">
            <p>Powered by <a href="#" class="font-medium" style="color: var(--status-primary)">PayPulse</a></p>
            <p class="mt-1">Last updated: {{ now()->format('M d, Y H:i') }} UTC</p>
        </div>
    </div>

    @if($statusPage->custom_footer)
        {!! $statusPage->custom_footer !!}
    @endif
</body>
</html>
