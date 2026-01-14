<x-app-layout>
    <x-slot name="title">Incidents</x-slot>

    {{-- Page header --}}
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-bold text-gray-900">Incidents</h1>
            <p class="mt-1 text-sm text-gray-500">Track and manage service incidents</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="mt-6">
        <form method="GET" action="{{ route('incidents.index') }}" class="flex flex-wrap gap-4">
            <div>
                <select name="status" onchange="this.form.submit()"
                        class="block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-primary-600 sm:text-sm sm:leading-6">
                    <option value="">All Incidents</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="investigating" {{ request('status') === 'investigating' ? 'selected' : '' }}>Investigating</option>
                    <option value="identified" {{ request('status') === 'identified' ? 'selected' : '' }}>Identified</option>
                    <option value="monitoring" {{ request('status') === 'monitoring' ? 'selected' : '' }}>Monitoring</option>
                    <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                </select>
            </div>
        </form>
    </div>

    {{-- Incidents list --}}
    @if($incidents->count() > 0)
        <div class="mt-6 flow-root">
            <ul role="list" class="divide-y divide-gray-100">
                @foreach($incidents as $incident)
                    <li class="bg-white shadow sm:rounded-lg mb-4">
                        <a href="{{ route('incidents.show', $incident) }}" class="block hover:bg-gray-50">
                            <div class="px-4 py-5 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="h-3 w-3 rounded-full
                                            {{ $incident->status === 'resolved' ? 'bg-green-500' : '' }}
                                            {{ $incident->status === 'investigating' ? 'bg-red-500' : '' }}
                                            {{ $incident->status === 'identified' ? 'bg-yellow-500' : '' }}
                                            {{ $incident->status === 'monitoring' ? 'bg-blue-500' : '' }}"></div>
                                        <p class="truncate text-sm font-medium text-primary-600">
                                            {{ $incident->title ?? ucfirst(str_replace('_', ' ', $incident->cause)) . ' on ' . $incident->monitor->name }}
                                        </p>
                                    </div>
                                    <div class="ml-2 flex flex-shrink-0">
                                        <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium
                                            {{ $incident->status === 'resolved' ? 'bg-green-100 text-green-700' : '' }}
                                            {{ $incident->status === 'investigating' ? 'bg-red-100 text-red-700' : '' }}
                                            {{ $incident->status === 'identified' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                            {{ $incident->status === 'monitoring' ? 'bg-blue-100 text-blue-700' : '' }}">
                                            {{ ucfirst($incident->status) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="mt-2 sm:flex sm:justify-between">
                                    <div class="sm:flex">
                                        <p class="flex items-center text-sm text-gray-500">
                                            <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M9.69 18.933l.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 00.281-.14c.186-.096.446-.24.757-.433.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 103 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 002.273 1.765 11.842 11.842 0 00.976.544l.062.029.018.008.006.003zM10 11.25a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z" clip-rule="evenodd" />
                                            </svg>
                                            {{ $incident->monitor->name }}
                                        </p>
                                        <p class="mt-2 flex items-center text-sm text-gray-500 sm:ml-6 sm:mt-0">
                                            <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M5.75 2a.75.75 0 01.75.75V4h7V2.75a.75.75 0 011.5 0V4h.25A2.75 2.75 0 0118 6.75v8.5A2.75 2.75 0 0115.25 18H4.75A2.75 2.75 0 012 15.25v-8.5A2.75 2.75 0 014.75 4H5V2.75A.75.75 0 015.75 2zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75z" clip-rule="evenodd" />
                                            </svg>
                                            Started {{ $incident->started_at->diffForHumans() }}
                                        </p>
                                    </div>
                                    <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                        @if($incident->status === 'resolved')
                                            <span class="text-green-600">
                                                Resolved in {{ $incident->duration_seconds ? gmdate('H:i:s', $incident->duration_seconds) : '-' }}
                                            </span>
                                        @else
                                            <span class="text-red-600">
                                                Ongoing for {{ $incident->started_at->diffForHumans(null, true) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="mt-4">
            {{ $incidents->links() }}
        </div>
    @else
        <div class="mt-6 text-center rounded-lg border-2 border-dashed border-gray-300 p-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="mt-2 text-sm font-semibold text-gray-900">No incidents</h3>
            <p class="mt-1 text-sm text-gray-500">
                @if(request('status'))
                    No incidents match your current filter.
                @else
                    All systems are operational. Great job!
                @endif
            </p>
            @if(request('status'))
                <div class="mt-6">
                    <a href="{{ route('incidents.index') }}" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                        Clear filter
                    </a>
                </div>
            @endif
        </div>
    @endif
</x-app-layout>
