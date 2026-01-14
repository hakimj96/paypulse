<x-admin-layout>
    <x-slot name="title">Admin Dashboard</x-slot>

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Admin Dashboard</h1>
        <p class="mt-1 text-sm text-gray-500">System-wide statistics and overview</p>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Total Organizations</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($stats['total_organizations']) }}</dd>
        </div>

        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Total Users</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($stats['total_users']) }}</dd>
        </div>

        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Total Monitors</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($stats['total_monitors']) }}</dd>
            <dd class="mt-1 text-sm text-gray-500">{{ number_format($stats['active_monitors']) }} active</dd>
        </div>

        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Active Incidents</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight {{ $stats['active_incidents'] > 0 ? 'text-red-600' : 'text-green-600' }}">
                {{ number_format($stats['active_incidents']) }}
            </dd>
            <dd class="mt-1 text-sm text-gray-500">{{ number_format($stats['total_incidents']) }} total</dd>
        </div>
    </div>

    {{-- Second Row Stats --}}
    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Checks Today</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($stats['checks_today']) }}</dd>
        </div>

        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Checks This Month</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($stats['checks_this_month']) }}</dd>
        </div>

        <div class="col-span-2 overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Monitor Status Distribution</dt>
            <dd class="mt-3 flex items-center gap-6">
                <div class="flex items-center">
                    <span class="inline-block h-3 w-3 rounded-full bg-green-500 mr-2"></span>
                    <span class="text-sm text-gray-600">{{ $monitorStatus['up'] }} Up</span>
                </div>
                <div class="flex items-center">
                    <span class="inline-block h-3 w-3 rounded-full bg-red-500 mr-2"></span>
                    <span class="text-sm text-gray-600">{{ $monitorStatus['down'] }} Down</span>
                </div>
                <div class="flex items-center">
                    <span class="inline-block h-3 w-3 rounded-full bg-yellow-500 mr-2"></span>
                    <span class="text-sm text-gray-600">{{ $monitorStatus['degraded'] }} Degraded</span>
                </div>
                <div class="flex items-center">
                    <span class="inline-block h-3 w-3 rounded-full bg-gray-400 mr-2"></span>
                    <span class="text-sm text-gray-600">{{ $monitorStatus['unknown'] }} Unknown</span>
                </div>
            </dd>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-2">
        {{-- Organizations by Plan --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Organizations by Plan</h3>
                <div class="mt-4">
                    @foreach($organizationsByPlan as $item)
                        <div class="flex items-center justify-between py-2 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                            <span class="text-sm text-gray-600">{{ $item['plan'] }}</span>
                            <span class="text-sm font-medium text-gray-900">{{ $item['count'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Recent Incidents --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Recent Incidents (All Orgs)</h3>
                @if($recentIncidents->count() > 0)
                    <ul class="mt-4 divide-y divide-gray-100">
                        @foreach($recentIncidents->take(5) as $incident)
                            <li class="py-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $incident->monitor->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $incident->monitor->organization->name }}</p>
                                    </div>
                                    <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium
                                        {{ $incident->status === 'resolved' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ ucfirst($incident->status) }}
                                    </span>
                                </div>
                                <p class="mt-1 text-xs text-gray-400">{{ $incident->started_at->diffForHumans() }}</p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-4 text-sm text-gray-500">No incidents recorded</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Recent Organizations --}}
    <div class="mt-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h2 class="text-base font-semibold leading-6 text-gray-900">Recent Organizations</h2>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <a href="{{ route('admin.organizations.index') }}" class="text-sm font-semibold text-primary-600 hover:text-primary-500">
                    View all <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
        <div class="mt-4 flow-root">
            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Organization</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Plan</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Users</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Monitors</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Created</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">View</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach($recentOrganizations as $org)
                                    <tr>
                                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                            <div class="font-medium text-gray-900">{{ $org->name }}</div>
                                            <div class="text-gray-400">{{ $org->slug }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            <span class="inline-flex items-center rounded-md bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">
                                                {{ $org->plan?->name ?? 'No Plan' }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $org->users_count }}</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $org->monitors_count }}</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $org->created_at->format('M d, Y') }}</td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <a href="{{ route('admin.organizations.show', $org) }}" class="text-primary-600 hover:text-primary-900">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
