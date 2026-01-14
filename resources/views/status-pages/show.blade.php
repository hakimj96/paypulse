<x-app-layout>
    <x-slot name="title">{{ $statusPage->name }}</x-slot>

    <div class="mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('status-pages.index') }}" class="text-gray-400 hover:text-gray-500">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
            </a>
            <div class="flex-1">
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-900">{{ $statusPage->name }}</h1>
                    @if($statusPage->is_public)
                        <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Public</span>
                    @else
                        <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">Private</span>
                    @endif
                </div>
                <p class="mt-1 text-sm text-gray-500">/status/{{ $statusPage->slug }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('status.public', $statusPage->slug) }}" target="_blank" class="rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-200">
                    View Public Page
                </a>
                <a href="{{ route('status-pages.edit', $statusPage) }}" class="rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                    Edit
                </a>
                <form method="POST" action="{{ route('status-pages.destroy', $statusPage) }}" onsubmit="return confirm('Are you sure you want to delete this status page?')">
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
        {{-- Page Details --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Page Details</h3>
                <dl class="mt-4 divide-y divide-gray-100">
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Name</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $statusPage->name }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">URL Slug</dt>
                        <dd class="col-span-2 text-sm text-gray-900">/status/{{ $statusPage->slug }}</dd>
                    </div>
                    @if($statusPage->custom_domain)
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Custom Domain</dt>
                            <dd class="col-span-2 text-sm text-gray-900">{{ $statusPage->custom_domain }}</dd>
                        </div>
                    @endif
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Visibility</dt>
                        <dd class="col-span-2 text-sm">
                            @if($statusPage->is_public)
                                <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Public</span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">Private</span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Created</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $statusPage->created_at->format('M d, Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Display Options --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Display Options</h3>
                <dl class="mt-4 divide-y divide-gray-100">
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Show Uptime</dt>
                        <dd class="col-span-2 text-sm">
                            @if($statusPage->show_uptime)
                                <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Yes</span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">No</span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Show Response Time</dt>
                        <dd class="col-span-2 text-sm">
                            @if($statusPage->show_response_time)
                                <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Yes</span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">No</span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Allow Subscriptions</dt>
                        <dd class="col-span-2 text-sm">
                            @if($statusPage->allow_subscriptions)
                                <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Yes</span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">No</span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Primary Color</dt>
                        <dd class="col-span-2 text-sm text-gray-900 flex items-center gap-2">
                            <span class="h-5 w-5 rounded" style="background-color: {{ $statusPage->primary_color }}"></span>
                            {{ $statusPage->primary_color }}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    {{-- Components --}}
    <div class="mt-6 bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Components ({{ $statusPage->components->count() }})</h3>
            </div>
            @if($statusPage->components->count() > 0)
                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach($statusPage->components as $component)
                        <li class="flex items-center justify-between py-3">
                            <div class="flex items-center gap-3">
                                @if($component->monitor)
                                    <div class="h-2.5 w-2.5 rounded-full
                                        {{ $component->monitor->status === 'up' ? 'bg-green-500' : '' }}
                                        {{ $component->monitor->status === 'down' ? 'bg-red-500' : '' }}
                                        {{ $component->monitor->status === 'paused' ? 'bg-gray-400' : '' }}
                                        {{ $component->monitor->status === 'pending' ? 'bg-yellow-500' : '' }}"></div>
                                @else
                                    <div class="h-2.5 w-2.5 rounded-full bg-gray-400"></div>
                                @endif
                                <span class="text-sm font-medium text-gray-900">{{ $component->name }}</span>
                            </div>
                            @if($component->monitor)
                                <a href="{{ route('monitors.show', $component->monitor) }}" class="text-sm text-primary-600 hover:text-primary-500">
                                    View Monitor
                                </a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-4 text-sm text-gray-500">No components added to this status page yet.</p>
            @endif
        </div>
    </div>

    {{-- Subscribers --}}
    <div class="mt-6 bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-base font-semibold leading-6 text-gray-900">Subscribers ({{ $statusPage->subscribers->count() }})</h3>
            @if($statusPage->subscribers->count() > 0)
                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach($statusPage->subscribers as $subscriber)
                        <li class="flex items-center justify-between py-3">
                            <div class="flex items-center gap-3">
                                <span class="text-sm text-gray-900">{{ $subscriber->email }}</span>
                                @if($subscriber->is_verified)
                                    <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Verified</span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-700">Pending</span>
                                @endif
                            </div>
                            <span class="text-sm text-gray-500">{{ $subscriber->created_at->format('M d, Y') }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-4 text-sm text-gray-500">No subscribers yet.</p>
            @endif
        </div>
    </div>
</x-app-layout>
