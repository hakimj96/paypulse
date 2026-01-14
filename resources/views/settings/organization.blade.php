<x-app-layout>
    <x-slot name="title">Organization Settings</x-slot>

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Settings</h1>
        <p class="mt-1 text-sm text-gray-500">Manage your account and organization settings</p>
    </div>

    {{-- Settings navigation --}}
    <div class="border-b border-gray-200 mb-8">
        <nav class="-mb-px flex space-x-8">
            <a href="{{ route('settings.profile') }}" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                Profile
            </a>
            <a href="{{ route('settings.organization') }}" class="border-primary-500 text-primary-600 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                Organization
            </a>
            <a href="{{ route('settings.billing') }}" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                Billing
            </a>
            <a href="{{ route('settings.api-tokens') }}" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                API Tokens
            </a>
        </nav>
    </div>

    <div class="space-y-8">
        {{-- Organization Information --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Organization Information</h3>
                <p class="mt-1 text-sm text-gray-500">Update your organization details.</p>

                <form method="POST" action="{{ route('settings.organization.update') }}" class="mt-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                        <div class="sm:col-span-4">
                            <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Organization Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $organization->name) }}" required
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 @error('name') ring-red-300 @enderror">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-4">
                            <label for="billing_email" class="block text-sm font-medium leading-6 text-gray-900">Billing Email</label>
                            <input type="email" name="billing_email" id="billing_email" value="{{ old('billing_email', $organization->billing_email) }}"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                            <p class="mt-2 text-sm text-gray-500">Invoices and billing notifications will be sent to this email.</p>
                        </div>

                        <div class="sm:col-span-3">
                            <label for="timezone" class="block text-sm font-medium leading-6 text-gray-900">Default Timezone</label>
                            <select name="timezone" id="timezone"
                                    class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                <option value="Asia/Kuala_Lumpur" {{ old('timezone', $organization->timezone) === 'Asia/Kuala_Lumpur' ? 'selected' : '' }}>Asia/Kuala_Lumpur (GMT+8)</option>
                                <option value="Asia/Singapore" {{ old('timezone', $organization->timezone) === 'Asia/Singapore' ? 'selected' : '' }}>Asia/Singapore (GMT+8)</option>
                                <option value="Asia/Hong_Kong" {{ old('timezone', $organization->timezone) === 'Asia/Hong_Kong' ? 'selected' : '' }}>Asia/Hong_Kong (GMT+8)</option>
                                <option value="Asia/Tokyo" {{ old('timezone', $organization->timezone) === 'Asia/Tokyo' ? 'selected' : '' }}>Asia/Tokyo (GMT+9)</option>
                                <option value="Australia/Sydney" {{ old('timezone', $organization->timezone) === 'Australia/Sydney' ? 'selected' : '' }}>Australia/Sydney (GMT+11)</option>
                                <option value="UTC" {{ old('timezone', $organization->timezone) === 'UTC' ? 'selected' : '' }}>UTC</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center gap-x-4">
                        <button type="submit" class="rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                            Save Changes
                        </button>
                        @if(session('success'))
                            <p class="text-sm text-green-600">{{ session('success') }}</p>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- Current Plan --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Current Plan</h3>
                <div class="mt-4 flex items-center justify-between">
                    <div>
                        <p class="text-lg font-semibold text-gray-900">{{ $organization->plan?->name ?? 'Free' }}</p>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ $organization->plan?->monitors_limit ?? 3 }} monitors &middot;
                            {{ $organization->plan?->check_interval_seconds ? ($organization->plan->check_interval_seconds / 60) . ' min checks' : '5 min checks' }} &middot;
                            {{ $organization->plan?->retention_days ?? 7 }} days retention
                        </p>
                    </div>
                    <a href="{{ route('settings.billing') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                        Manage Plan
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
