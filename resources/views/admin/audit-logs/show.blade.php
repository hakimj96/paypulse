<x-admin-layout>
    <x-slot name="title">Audit Log Details</x-slot>

    <div class="mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.audit-logs.index') }}" class="text-gray-400 hover:text-gray-500">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Audit Log Details</h1>
                <p class="mt-1 text-sm text-gray-500">{{ $auditLog->created_at->format('M d, Y H:i:s') }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- Basic Information --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Log Information</h3>
                <dl class="mt-4 divide-y divide-gray-100">
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Action</dt>
                        <dd class="col-span-2 text-sm text-gray-900">
                            <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium
                                {{ str_contains($auditLog->action, 'create') ? 'bg-green-100 text-green-700' : '' }}
                                {{ str_contains($auditLog->action, 'update') ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ str_contains($auditLog->action, 'delete') ? 'bg-red-100 text-red-700' : '' }}
                                {{ !str_contains($auditLog->action, 'create') && !str_contains($auditLog->action, 'update') && !str_contains($auditLog->action, 'delete') ? 'bg-gray-100 text-gray-700' : '' }}">
                                {{ $auditLog->action }}
                            </span>
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Entity Type</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $auditLog->entity_type }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Entity ID</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $auditLog->entity_id ?? '-' }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Timestamp</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $auditLog->created_at->format('M d, Y H:i:s T') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- User & Organization --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Context</h3>
                <dl class="mt-4 divide-y divide-gray-100">
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">User</dt>
                        <dd class="col-span-2 text-sm text-gray-900">
                            @if($auditLog->user)
                                <div>{{ $auditLog->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $auditLog->user->email }}</div>
                            @else
                                <span class="text-gray-400">System</span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Organization</dt>
                        <dd class="col-span-2 text-sm text-gray-900">
                            @if($auditLog->organization)
                                <a href="{{ route('admin.organizations.show', $auditLog->organization) }}" class="text-primary-600 hover:text-primary-500">
                                    {{ $auditLog->organization->name }}
                                </a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">IP Address</dt>
                        <dd class="col-span-2 text-sm text-gray-900 font-mono">{{ $auditLog->ip_address ?? '-' }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">User Agent</dt>
                        <dd class="col-span-2 text-sm text-gray-500 break-all">{{ $auditLog->user_agent ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Old Values --}}
        @if($auditLog->old_values)
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Previous Values</h3>
                    <div class="mt-4">
                        <pre class="overflow-x-auto rounded-lg bg-gray-900 p-4 text-sm text-gray-100"><code>{{ json_encode($auditLog->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</code></pre>
                    </div>
                </div>
            </div>
        @endif

        {{-- New Values --}}
        @if($auditLog->new_values)
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">New Values</h3>
                    <div class="mt-4">
                        <pre class="overflow-x-auto rounded-lg bg-gray-900 p-4 text-sm text-gray-100"><code>{{ json_encode($auditLog->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</code></pre>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-admin-layout>
