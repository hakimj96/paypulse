<x-app-layout>
    <x-slot name="title">{{ $alertPolicy->name }}</x-slot>

    <div class="mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('alert-policies.index') }}" class="text-gray-400 hover:text-gray-500">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
            </a>
            <div class="flex-1">
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-900">{{ $alertPolicy->name }}</h1>
                    @if($alertPolicy->is_enabled)
                        <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Enabled</span>
                    @else
                        <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">Disabled</span>
                    @endif
                </div>
                <p class="mt-1 text-sm text-gray-500">Alert Policy</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('alert-policies.edit', $alertPolicy) }}" class="rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                    Edit Policy
                </a>
                <form method="POST" action="{{ route('alert-policies.destroy', $alertPolicy) }}" onsubmit="return confirm('Are you sure you want to delete this policy?')">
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
        {{-- Policy Details --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Policy Details</h3>
                <dl class="mt-4 divide-y divide-gray-100">
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Name</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $alertPolicy->name }}</dd>
                    </div>
                    @if($alertPolicy->description)
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Description</dt>
                            <dd class="col-span-2 text-sm text-gray-900">{{ $alertPolicy->description }}</dd>
                        </div>
                    @endif
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="col-span-2 text-sm">
                            @if($alertPolicy->is_enabled)
                                <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Enabled</span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">Disabled</span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Consecutive Failures</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $alertPolicy->consecutive_failures }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Cooldown</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $alertPolicy->cooldown_minutes }} minutes</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Created</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $alertPolicy->created_at->format('M d, Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Trigger Conditions --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Trigger Conditions</h3>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach($alertPolicy->trigger_on ?? [] as $trigger)
                        <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium
                            {{ $trigger === 'downtime' ? 'bg-red-100 text-red-700' : '' }}
                            {{ $trigger === 'degraded' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $trigger === 'ssl_expiry' ? 'bg-orange-100 text-orange-700' : '' }}
                            {{ $trigger === 'ssl_error' ? 'bg-orange-100 text-orange-700' : '' }}
                            {{ $trigger === 'recovery' ? 'bg-green-100 text-green-700' : '' }}">
                            @switch($trigger)
                                @case('downtime')
                                    Downtime
                                    @break
                                @case('degraded')
                                    Degraded Performance
                                    @break
                                @case('ssl_expiry')
                                    SSL Expiry
                                    @break
                                @case('ssl_error')
                                    SSL Error
                                    @break
                                @case('recovery')
                                    Recovery
                                    @break
                                @default
                                    {{ ucfirst($trigger) }}
                            @endswitch
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Alert Channels --}}
    <div class="mt-6 bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-base font-semibold leading-6 text-gray-900">Alert Channels ({{ $alertPolicy->channels->count() }})</h3>
            @if($alertPolicy->channels->count() > 0)
                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach($alertPolicy->channels as $channel)
                        <li class="flex items-center justify-between py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('alert-channels.show', $channel) }}" class="text-sm font-medium text-primary-600 hover:text-primary-500">
                                    {{ $channel->name }}
                                </a>
                            </div>
                            <span class="inline-flex items-center rounded-md bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">
                                {{ ucfirst($channel->type) }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-4 text-sm text-gray-500">No alert channels assigned to this policy.</p>
            @endif
        </div>
    </div>

    {{-- Associated Monitors --}}
    <div class="mt-6 bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-base font-semibold leading-6 text-gray-900">Associated Monitors ({{ $alertPolicy->monitors->count() }})</h3>
            @if($alertPolicy->monitors->count() > 0)
                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach($alertPolicy->monitors as $monitor)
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
                <p class="mt-4 text-sm text-gray-500">No monitors are using this policy yet.</p>
            @endif
        </div>
    </div>
</x-app-layout>
