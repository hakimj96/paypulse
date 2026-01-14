<x-app-layout>
    <x-slot name="title">Monitors</x-slot>

    {{-- Page header --}}
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-bold text-gray-900">Monitors</h1>
            <p class="mt-1 text-sm text-gray-500">Track the health and performance of your APIs and services</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <a href="{{ route('monitors.create') }}" class="block rounded-md bg-primary-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                Add monitor
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="mt-6">
        <form method="GET" action="{{ route('monitors.index') }}" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <label for="search" class="sr-only">Search</label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                           class="block w-full rounded-md border-0 py-1.5 pl-10 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6"
                           placeholder="Search monitors...">
                </div>
            </div>
            <div>
                <select name="status" onchange="this.form.submit()"
                        class="block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-primary-600 sm:text-sm sm:leading-6">
                    <option value="">All Statuses</option>
                    <option value="up" {{ request('status') === 'up' ? 'selected' : '' }}>Up</option>
                    <option value="down" {{ request('status') === 'down' ? 'selected' : '' }}>Down</option>
                    <option value="degraded" {{ request('status') === 'degraded' ? 'selected' : '' }}>Degraded</option>
                    <option value="unknown" {{ request('status') === 'unknown' ? 'selected' : '' }}>Unknown</option>
                </select>
            </div>
            <div>
                <select name="type" onchange="this.form.submit()"
                        class="block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-primary-600 sm:text-sm sm:leading-6">
                    <option value="">All Types</option>
                    <option value="http" {{ request('type') === 'http' ? 'selected' : '' }}>HTTP</option>
                    <option value="tcp" {{ request('type') === 'tcp' ? 'selected' : '' }}>TCP</option>
                    <option value="ping" {{ request('type') === 'ping' ? 'selected' : '' }}>Ping</option>
                    <option value="dns" {{ request('type') === 'dns' ? 'selected' : '' }}>DNS</option>
                    <option value="ssl" {{ request('type') === 'ssl' ? 'selected' : '' }}>SSL</option>
                </select>
            </div>
        </form>
    </div>

    {{-- Monitors list --}}
    @if($monitors->count() > 0)
        <div class="mt-6 flow-root">
            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Monitor</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Type</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Response</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Uptime</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Last Check</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">Actions</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach($monitors as $monitor)
                                    <tr class="{{ $monitor->is_paused ? 'bg-gray-50' : '' }}">
                                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                            <div class="flex items-center">
                                                <div class="h-2.5 w-2.5 rounded-full mr-3
                                                    {{ $monitor->is_paused ? 'bg-gray-400' : '' }}
                                                    {{ !$monitor->is_paused && $monitor->last_status === 'up' ? 'bg-green-500' : '' }}
                                                    {{ !$monitor->is_paused && $monitor->last_status === 'down' ? 'bg-red-500' : '' }}
                                                    {{ !$monitor->is_paused && $monitor->last_status === 'degraded' ? 'bg-yellow-500' : '' }}
                                                    {{ !$monitor->is_paused && $monitor->last_status === 'unknown' ? 'bg-gray-400' : '' }}"></div>
                                                <div>
                                                    <a href="{{ route('monitors.show', $monitor) }}" class="font-medium text-gray-900 hover:text-primary-600">
                                                        {{ $monitor->name }}
                                                    </a>
                                                    <div class="text-gray-400 text-xs truncate max-w-xs">{{ $monitor->url }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">
                                                {{ strtoupper($monitor->type) }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                                            @if($monitor->is_paused)
                                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">
                                                    Paused
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium
                                                    {{ $monitor->last_status === 'up' ? 'bg-green-100 text-green-700' : '' }}
                                                    {{ $monitor->last_status === 'down' ? 'bg-red-100 text-red-700' : '' }}
                                                    {{ $monitor->last_status === 'degraded' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                                    {{ $monitor->last_status === 'unknown' ? 'bg-gray-100 text-gray-700' : '' }}">
                                                    {{ ucfirst($monitor->last_status) }}
                                                    @if($monitor->last_status_code)
                                                        ({{ $monitor->last_status_code }})
                                                    @endif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {{ $monitor->last_response_time_ms ? $monitor->last_response_time_ms . 'ms' : '-' }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                                            <div class="flex flex-col">
                                                <span class="{{ ($monitor->uptime_24h ?? 100) >= 99 ? 'text-green-600' : (($monitor->uptime_24h ?? 100) >= 95 ? 'text-yellow-600' : 'text-red-600') }}">
                                                    24h: {{ $monitor->uptime_24h ? number_format($monitor->uptime_24h, 1) . '%' : '-' }}
                                                </span>
                                                <span class="text-xs text-gray-400">
                                                    30d: {{ $monitor->uptime_30d ? number_format($monitor->uptime_30d, 1) . '%' : '-' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {{ $monitor->last_checked_at ? $monitor->last_checked_at->diffForHumans() : 'Never' }}
                                        </td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <div x-data="dropdown" class="relative inline-block text-left">
                                                <button @click="toggle" type="button" class="text-gray-400 hover:text-gray-500">
                                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path d="M10 3a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM10 8.5a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM11.5 15.5a1.5 1.5 0 10-3 0 1.5 1.5 0 003 0z" />
                                                    </svg>
                                                </button>
                                                <div x-show="open" x-cloak @click.away="close" x-transition
                                                     class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5">
                                                    <a href="{{ route('monitors.show', $monitor) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">View details</a>
                                                    <a href="{{ route('monitors.edit', $monitor) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Edit</a>
                                                    <form method="POST" action="{{ route('monitors.check-now', $monitor) }}">
                                                        @csrf
                                                        <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100">Check now</button>
                                                    </form>
                                                    @if($monitor->is_paused)
                                                        <form method="POST" action="{{ route('monitors.resume', $monitor) }}">
                                                            @csrf
                                                            <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100">Resume</button>
                                                        </form>
                                                    @else
                                                        <form method="POST" action="{{ route('monitors.pause', $monitor) }}">
                                                            @csrf
                                                            <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100">Pause</button>
                                                        </form>
                                                    @endif
                                                    <form method="POST" action="{{ route('monitors.destroy', $monitor) }}" onsubmit="return confirm('Are you sure you want to delete this monitor?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-gray-100">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            {{ $monitors->links() }}
        </div>
    @else
        <div class="mt-6 text-center rounded-lg border-2 border-dashed border-gray-300 p-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
            </svg>
            <h3 class="mt-2 text-sm font-semibold text-gray-900">No monitors found</h3>
            <p class="mt-1 text-sm text-gray-500">
                @if(request('search') || request('status') || request('type'))
                    No monitors match your current filters.
                @else
                    Get started by creating your first monitor.
                @endif
            </p>
            <div class="mt-6">
                @if(request('search') || request('status') || request('type'))
                    <a href="{{ route('monitors.index') }}" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                        Clear filters
                    </a>
                @else
                    <a href="{{ route('monitors.create') }}" class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                        <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                        </svg>
                        Add Monitor
                    </a>
                @endif
            </div>
        </div>
    @endif
</x-app-layout>
