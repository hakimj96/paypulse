<x-admin-layout>
    <x-slot name="title">{{ $organization->name }}</x-slot>

    <div class="mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.organizations.index') }}" class="text-gray-400 hover:text-gray-500">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
            </a>
            <div class="flex-1">
                <h1 class="text-2xl font-bold text-gray-900">{{ $organization->name }}</h1>
                <p class="mt-1 text-sm text-gray-500">{{ $organization->slug }}</p>
            </div>
            <a href="{{ route('admin.organizations.edit', $organization) }}" class="rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                Edit Organization
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-4">
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Total Monitors</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ $stats['total_monitors'] }}</dd>
            <dd class="text-sm text-gray-500">{{ $stats['active_monitors'] }} active</dd>
        </div>
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Total Incidents</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ $stats['total_incidents'] }}</dd>
            <dd class="text-sm text-gray-500">{{ $stats['active_incidents'] }} active</dd>
        </div>
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Plan</dt>
            <dd class="mt-1 text-xl font-semibold tracking-tight text-gray-900">{{ $organization->plan?->name ?? 'No Plan' }}</dd>
        </div>
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Created</dt>
            <dd class="mt-1 text-xl font-semibold tracking-tight text-gray-900">{{ $organization->created_at->format('M d, Y') }}</dd>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-2">
        {{-- Organization Details --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Organization Details</h3>
                <dl class="mt-4 divide-y divide-gray-100">
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Name</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $organization->name }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Slug</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $organization->slug }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Billing Email</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $organization->billing_email ?? '-' }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Timezone</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $organization->timezone ?? 'UTC' }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Trial Ends</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $organization->trial_ends_at?->format('M d, Y') ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Users --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Users ({{ $organization->users->count() }})</h3>
                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach($organization->users as $user)
                        <li class="py-3 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">
                                    {{ ucfirst($user->role) }}
                                </span>
                                <a href="{{ route('admin.users.show', $user) }}" class="text-primary-600 hover:text-primary-500 text-sm">View</a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- Monitors --}}
    <div class="mt-8 overflow-hidden rounded-lg bg-white shadow">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-base font-semibold leading-6 text-gray-900">Monitors ({{ $organization->monitors->count() }})</h3>
            @if($organization->monitors->count() > 0)
                <div class="mt-4 flow-root">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead>
                            <tr>
                                <th scope="col" class="py-3.5 pl-0 pr-3 text-left text-sm font-semibold text-gray-900">Monitor</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Type</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Incidents</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($organization->monitors as $monitor)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-0 pr-3 text-sm">
                                        <div class="font-medium text-gray-900">{{ $monitor->name }}</div>
                                        <div class="text-gray-400 text-xs">{{ Str::limit($monitor->url, 50) }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ strtoupper($monitor->type) }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium
                                            {{ $monitor->last_status === 'up' ? 'bg-green-100 text-green-700' : '' }}
                                            {{ $monitor->last_status === 'down' ? 'bg-red-100 text-red-700' : '' }}
                                            {{ $monitor->last_status === 'degraded' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                            {{ $monitor->last_status === 'unknown' ? 'bg-gray-100 text-gray-700' : '' }}">
                                            {{ ucfirst($monitor->last_status) }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $monitor->incidents->count() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="mt-4 text-sm text-gray-500">No monitors configured</p>
            @endif
        </div>
    </div>

    {{-- Danger Zone --}}
    <div class="mt-8 overflow-hidden rounded-lg bg-white shadow border border-red-200">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-base font-semibold leading-6 text-red-900">Danger Zone</h3>
            <p class="mt-2 text-sm text-gray-500">Deleting an organization will permanently remove all its data including users, monitors, and incidents.</p>
            <div class="mt-4">
                <form method="POST" action="{{ route('admin.organizations.destroy', $organization) }}" onsubmit="return confirm('Are you sure you want to delete this organization? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">
                        Delete Organization
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
