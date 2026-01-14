<x-app-layout>
    <x-slot name="title">Incident #{{ $incident->id }}</x-slot>

    {{-- Page header --}}
    <div class="mb-8">
        <div class="sm:flex sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('incidents.index') }}" class="text-gray-400 hover:text-gray-500">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                    </svg>
                </a>
                <div>
                    <div class="flex items-center gap-3">
                        <div class="h-3 w-3 rounded-full
                            {{ $incident->status === 'resolved' ? 'bg-green-500' : '' }}
                            {{ $incident->status === 'investigating' ? 'bg-red-500' : '' }}
                            {{ $incident->status === 'identified' ? 'bg-yellow-500' : '' }}
                            {{ $incident->status === 'monitoring' ? 'bg-blue-500' : '' }}"></div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            {{ $incident->title ?? ucfirst(str_replace('_', ' ', $incident->cause)) }}
                        </h1>
                        <span class="inline-flex items-center rounded-md px-2.5 py-1 text-sm font-medium
                            {{ $incident->status === 'resolved' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $incident->status === 'investigating' ? 'bg-red-100 text-red-700' : '' }}
                            {{ $incident->status === 'identified' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $incident->status === 'monitoring' ? 'bg-blue-100 text-blue-700' : '' }}">
                            {{ ucfirst($incident->status) }}
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">
                        <a href="{{ route('monitors.show', $incident->monitor) }}" class="text-primary-600 hover:text-primary-500">{{ $incident->monitor->name }}</a>
                        &middot; Started {{ $incident->started_at->format('M d, Y \a\t H:i:s') }}
                    </p>
                </div>
            </div>
            @if($incident->status !== 'resolved')
                <div class="mt-4 flex items-center gap-3 sm:mt-0">
                    @if(!$incident->acknowledged_at)
                        <form method="POST" action="{{ route('incidents.acknowledge', $incident) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                                Acknowledge
                            </button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('incidents.resolve', $incident) }}" x-data="{ showResolve: false }">
                        @csrf
                        <button type="submit" class="inline-flex items-center rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">
                            Resolve
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        {{-- Main content --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- Post Update --}}
            @if($incident->status !== 'resolved')
                <div class="bg-white shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-base font-semibold leading-6 text-gray-900">Post Update</h3>
                        <form method="POST" action="{{ route('incidents.update', $incident) }}" class="mt-4">
                            @csrf
                            @method('PUT')

                            <div class="space-y-4">
                                <div>
                                    <label for="status" class="block text-sm font-medium leading-6 text-gray-900">Status</label>
                                    <select name="status" id="status"
                                            class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                        <option value="investigating" {{ $incident->status === 'investigating' ? 'selected' : '' }}>Investigating</option>
                                        <option value="identified" {{ $incident->status === 'identified' ? 'selected' : '' }}>Identified</option>
                                        <option value="monitoring" {{ $incident->status === 'monitoring' ? 'selected' : '' }}>Monitoring</option>
                                        <option value="resolved">Resolved</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="message" class="block text-sm font-medium leading-6 text-gray-900">Message</label>
                                    <textarea name="message" id="message" rows="3" required
                                              placeholder="Describe what's happening..."
                                              class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6"></textarea>
                                </div>

                                <div class="flex items-center justify-between">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="is_public" value="1" checked
                                               class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                        <span class="ml-2 text-sm text-gray-900">Show on status page</span>
                                    </label>
                                    <button type="submit" class="rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                                        Post Update
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Timeline --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Timeline</h3>
                    <div class="mt-6 flow-root">
                        <ul role="list" class="-mb-8">
                            @foreach($incident->updates->sortByDesc('created_at') as $update)
                                <li>
                                    <div class="relative pb-8">
                                        @if(!$loop->last)
                                            <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                        @endif
                                        <div class="relative flex space-x-3">
                                            <div>
                                                <span class="h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white
                                                    {{ $update->status === 'resolved' ? 'bg-green-500' : '' }}
                                                    {{ $update->status === 'investigating' ? 'bg-red-500' : '' }}
                                                    {{ $update->status === 'identified' ? 'bg-yellow-500' : '' }}
                                                    {{ $update->status === 'monitoring' ? 'bg-blue-500' : '' }}">
                                                    @if($update->status === 'resolved')
                                                        <svg class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                                        </svg>
                                                    @else
                                                        <svg class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd" />
                                                        </svg>
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                                <div>
                                                    <p class="text-sm text-gray-900">
                                                        <span class="font-medium">{{ ucfirst($update->status) }}</span>
                                                        @if($update->user)
                                                            by {{ $update->user->name }}
                                                        @endif
                                                    </p>
                                                    <p class="mt-1 text-sm text-gray-500">{{ $update->message }}</p>
                                                </div>
                                                <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                                    <time datetime="{{ $update->created_at->toIso8601String() }}">{{ $update->created_at->format('M d, H:i') }}</time>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach

                            {{-- Initial incident creation --}}
                            <li>
                                <div class="relative pb-8">
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="h-8 w-8 rounded-full bg-red-500 flex items-center justify-center ring-8 ring-white">
                                                <svg class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                                                </svg>
                                            </span>
                                        </div>
                                        <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                            <div>
                                                <p class="text-sm text-gray-900">
                                                    <span class="font-medium">Incident Detected</span>
                                                </p>
                                                <p class="mt-1 text-sm text-gray-500">{{ ucfirst(str_replace('_', ' ', $incident->cause)) }} detected on {{ $incident->monitor->name }}</p>
                                            </div>
                                            <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                                <time datetime="{{ $incident->started_at->toIso8601String() }}">{{ $incident->started_at->format('M d, H:i') }}</time>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-8">
            {{-- Incident Details --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Details</h3>
                    <dl class="mt-4 divide-y divide-gray-100">
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Monitor</dt>
                            <dd class="col-span-2 text-sm text-gray-900">
                                <a href="{{ route('monitors.show', $incident->monitor) }}" class="text-primary-600 hover:text-primary-500">
                                    {{ $incident->monitor->name }}
                                </a>
                            </dd>
                        </div>
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Cause</dt>
                            <dd class="col-span-2 text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $incident->cause)) }}</dd>
                        </div>
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Started</dt>
                            <dd class="col-span-2 text-sm text-gray-900">{{ $incident->started_at->format('M d, Y H:i:s') }}</dd>
                        </div>
                        @if($incident->acknowledged_at)
                            <div class="py-3 grid grid-cols-3 gap-4">
                                <dt class="text-sm font-medium text-gray-500">Acknowledged</dt>
                                <dd class="col-span-2 text-sm text-gray-900">
                                    {{ $incident->acknowledged_at->format('M d, Y H:i:s') }}
                                    @if($incident->acknowledgedByUser)
                                        <span class="text-gray-500">by {{ $incident->acknowledgedByUser->name }}</span>
                                    @endif
                                </dd>
                            </div>
                        @endif
                        @if($incident->resolved_at)
                            <div class="py-3 grid grid-cols-3 gap-4">
                                <dt class="text-sm font-medium text-gray-500">Resolved</dt>
                                <dd class="col-span-2 text-sm text-gray-900">{{ $incident->resolved_at->format('M d, Y H:i:s') }}</dd>
                            </div>
                        @endif
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Duration</dt>
                            <dd class="col-span-2 text-sm text-gray-900">
                                @if($incident->duration_seconds)
                                    {{ $incident->getDurationForHumans() }}
                                @else
                                    {{ $incident->started_at->diffForHumans(null, true) }} (ongoing)
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Impact Summary --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Impact Summary</h3>
                    <div class="mt-4 grid grid-cols-2 gap-4">
                        <div class="bg-gray-50 rounded-lg p-3 text-center">
                            <p class="text-2xl font-bold text-gray-900">{{ $incident->updates->count() }}</p>
                            <p class="text-xs text-gray-500">Updates Posted</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 text-center">
                            <p class="text-2xl font-bold {{ $incident->status === 'resolved' ? 'text-green-600' : 'text-red-600' }}">
                                @if($incident->duration_seconds)
                                    {{ round($incident->duration_seconds / 60) }}m
                                @else
                                    {{ round($incident->started_at->diffInMinutes(now())) }}m
                                @endif
                            </p>
                            <p class="text-xs text-gray-500">{{ $incident->status === 'resolved' ? 'Total Downtime' : 'Current Downtime' }}</p>
                        </div>
                    </div>

                    @if($incident->acknowledged_at && $incident->started_at)
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">Time to Acknowledge</span>
                                <span class="font-medium">{{ $incident->started_at->diffForHumans($incident->acknowledged_at, true) }}</span>
                            </div>
                        </div>
                    @endif

                    @if($incident->resolved_at && $incident->started_at)
                        <div class="mt-2">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">Time to Resolve</span>
                                <span class="font-medium">{{ $incident->getDurationForHumans() }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Notes / Post-Mortem --}}
            <div class="bg-white shadow sm:rounded-lg" x-data="{ editing: false }">
                <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-semibold leading-6 text-gray-900">
                            {{ $incident->status === 'resolved' ? 'Post-Mortem Notes' : 'Internal Notes' }}
                        </h3>
                        <button @click="editing = !editing" type="button" class="text-sm text-primary-600 hover:text-primary-500">
                            <span x-text="editing ? 'Cancel' : '{{ $incident->notes ? 'Edit' : 'Add' }}'"></span>
                        </button>
                    </div>

                    <div x-show="!editing" class="mt-4">
                        @if($incident->notes)
                            <div class="prose prose-sm text-gray-500 max-w-none">
                                {!! nl2br(e($incident->notes)) !!}
                            </div>
                        @else
                            <p class="text-sm text-gray-400 italic">No notes added yet.</p>
                        @endif
                    </div>

                    <form x-show="editing" method="POST" action="{{ route('incidents.update', $incident) }}" class="mt-4">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="{{ $incident->status }}">
                        <input type="hidden" name="update_notes_only" value="1">
                        <div>
                            <textarea name="notes" rows="6"
                                      placeholder="{{ $incident->status === 'resolved' ? 'Document what happened, root cause analysis, and lessons learned...' : 'Add internal notes about this incident...' }}"
                                      class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">{{ $incident->notes }}</textarea>
                        </div>
                        <div class="mt-3 flex justify-end">
                            <button type="submit" class="rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                                Save Notes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Quick Actions --}}
            @if($incident->status === 'resolved')
                <div class="bg-white shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-base font-semibold leading-6 text-gray-900">Quick Actions</h3>
                        <div class="mt-4 space-y-3">
                            <a href="{{ route('monitors.show', $incident->monitor) }}" class="flex items-center gap-2 text-sm text-gray-600 hover:text-gray-900">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                View Monitor Details
                            </a>
                            <a href="{{ route('analytics.index') }}" class="flex items-center gap-2 text-sm text-gray-600 hover:text-gray-900">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                                </svg>
                                View Analytics
                            </a>
                            <a href="{{ route('incidents.index', ['monitor_id' => $incident->monitor_id]) }}" class="flex items-center gap-2 text-sm text-gray-600 hover:text-gray-900">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                View All Incidents for This Monitor
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
