<x-app-layout>
    <x-slot name="title">{{ $maintenance->name }}</x-slot>

    <div class="mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('maintenance.index') }}" class="text-gray-400 hover:text-gray-500">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
            </a>
            <div class="flex-1">
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-900">{{ $maintenance->name }}</h1>
                    @if(now()->between($maintenance->starts_at, $maintenance->ends_at))
                        <span class="inline-flex items-center rounded-md bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-700">Active</span>
                    @elseif($maintenance->starts_at->isFuture())
                        <span class="inline-flex items-center rounded-md bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">Scheduled</span>
                    @else
                        <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">Completed</span>
                    @endif
                    @if($maintenance->is_recurring)
                        <span class="inline-flex items-center rounded-md bg-purple-100 px-2 py-1 text-xs font-medium text-purple-700">Recurring</span>
                    @endif
                </div>
                <p class="mt-1 text-sm text-gray-500">Maintenance Window</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('maintenance.edit', $maintenance) }}" class="rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                    Edit
                </a>
                <form method="POST" action="{{ route('maintenance.destroy', $maintenance) }}" onsubmit="return confirm('Are you sure you want to delete this maintenance window?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- Details --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Details</h3>
                <dl class="mt-4 divide-y divide-gray-100">
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Name</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $maintenance->name }}</dd>
                    </div>
                    @if($maintenance->description)
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Description</dt>
                            <dd class="col-span-2 text-sm text-gray-900">{{ $maintenance->description }}</dd>
                        </div>
                    @endif
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Starts At</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $maintenance->starts_at->format('M d, Y H:i') }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Ends At</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $maintenance->ends_at->format('M d, Y H:i') }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Duration</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $maintenance->starts_at->diffForHumans($maintenance->ends_at, true) }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Created By</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $maintenance->createdBy?->name ?? 'Unknown' }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Created At</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $maintenance->created_at->format('M d, Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Options --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Options</h3>
                <dl class="mt-4 divide-y divide-gray-100">
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Suppress Alerts</dt>
                        <dd class="col-span-2 text-sm">
                            @if($maintenance->suppress_alerts)
                                <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Yes</span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">No</span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Show on Status Page</dt>
                        <dd class="col-span-2 text-sm">
                            @if($maintenance->show_on_status_page)
                                <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Yes</span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">No</span>
                            @endif
                        </dd>
                    </div>
                    @if($maintenance->is_recurring && $maintenance->recurrence_rule)
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Recurrence</dt>
                            <dd class="col-span-2 text-sm text-gray-900">
                                {{ ucfirst($maintenance->recurrence_rule['frequency'] ?? 'weekly') }}
                            </dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    {{-- Affected Monitors --}}
    <div class="mt-6 bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-base font-semibold leading-6 text-gray-900">Affected Monitors ({{ $maintenance->monitors->count() }})</h3>
            @if($maintenance->monitors->count() > 0)
                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach($maintenance->monitors as $monitor)
                        <li class="flex items-center justify-between py-3">
                            <div class="flex items-center gap-3">
                                <div class="h-2.5 w-2.5 rounded-full
                                    {{ $monitor->status === 'up' ? 'bg-green-500' : '' }}
                                    {{ $monitor->status === 'down' ? 'bg-red-500' : '' }}
                                    {{ $monitor->status === 'paused' ? 'bg-gray-400' : '' }}
                                    {{ $monitor->status === 'pending' ? 'bg-yellow-500' : '' }}"></div>
                                <a href="{{ route('monitors.show', $monitor) }}" class="text-sm font-medium text-primary-600 hover:text-primary-500">
                                    {{ $monitor->name }}
                                </a>
                            </div>
                            <span class="text-sm text-gray-500">{{ $monitor->url }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-4 text-sm text-gray-500">No monitors are affected by this maintenance window.</p>
            @endif
        </div>
    </div>
</x-app-layout>
