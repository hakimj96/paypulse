<x-admin-layout>
    <x-slot name="title">{{ $user->name }}</x-slot>

    <div class="mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.users.index') }}" class="text-gray-400 hover:text-gray-500">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
            </a>
            <div class="flex-1">
                <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
                <p class="mt-1 text-sm text-gray-500">{{ $user->email }}</p>
            </div>
            <a href="{{ route('admin.users.edit', $user) }}" class="rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                Edit User
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        {{-- User Details --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">User Details</h3>
                <dl class="mt-4 divide-y divide-gray-100">
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Name</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $user->name }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $user->email }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Role</dt>
                        <dd class="col-span-2 text-sm text-gray-900">
                            <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">
                                {{ ucfirst($user->role) }}
                            </span>
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Super Admin</dt>
                        <dd class="col-span-2 text-sm">
                            @if($user->is_super_admin)
                                <span class="inline-flex items-center rounded-md bg-red-100 px-2 py-1 text-xs font-medium text-red-700">Yes</span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">No</span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Email Verified</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $user->email_verified_at?->format('M d, Y H:i') ?? 'Not verified' }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Created</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $user->created_at->format('M d, Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Organization --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Organization</h3>
                @if($user->organization)
                    <dl class="mt-4 divide-y divide-gray-100">
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Name</dt>
                            <dd class="col-span-2 text-sm text-gray-900">
                                <a href="{{ route('admin.organizations.show', $user->organization) }}" class="text-primary-600 hover:text-primary-500">
                                    {{ $user->organization->name }}
                                </a>
                            </dd>
                        </div>
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Plan</dt>
                            <dd class="col-span-2 text-sm text-gray-900">
                                <span class="inline-flex items-center rounded-md bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">
                                    {{ $user->organization->plan?->name ?? 'No Plan' }}
                                </span>
                            </dd>
                        </div>
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Monitors</dt>
                            <dd class="col-span-2 text-sm text-gray-900">{{ $user->organization->monitors()->count() }}</dd>
                        </div>
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Team Members</dt>
                            <dd class="col-span-2 text-sm text-gray-900">{{ $user->organization->users()->count() }}</dd>
                        </div>
                    </dl>
                @else
                    <p class="mt-4 text-sm text-gray-500">This user is not associated with any organization.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="mt-8 overflow-hidden rounded-lg bg-white shadow">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-base font-semibold leading-6 text-gray-900">Quick Actions</h3>
            <div class="mt-4 flex flex-wrap gap-3">
                @if(!$user->is_super_admin)
                    <form method="POST" action="{{ route('admin.users.toggle-super-admin', $user) }}" class="inline">
                        @csrf
                        <button type="submit" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500"
                                onclick="return confirm('Are you sure you want to grant super admin privileges to this user?')">
                            Grant Super Admin
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.users.toggle-super-admin', $user) }}" class="inline">
                        @csrf
                        <button type="submit" class="rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-500"
                                onclick="return confirm('Are you sure you want to revoke super admin privileges from this user?')">
                            Revoke Super Admin
                        </button>
                    </form>
                @endif

                @if(!$user->email_verified_at)
                    <form method="POST" action="{{ route('admin.users.verify-email', $user) }}" class="inline">
                        @csrf
                        <button type="submit" class="rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">
                            Verify Email
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Danger Zone --}}
    <div class="mt-8 overflow-hidden rounded-lg bg-white shadow border border-red-200">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-base font-semibold leading-6 text-red-900">Danger Zone</h3>
            <p class="mt-2 text-sm text-gray-500">Deleting a user will remove their access to the platform. This action cannot be undone.</p>
            <div class="mt-4">
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Are you sure you want to delete this user? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">
                        Delete User
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
