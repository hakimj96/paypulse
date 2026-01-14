<x-app-layout>
    <x-slot name="title">Edit {{ $alertPolicy->name }}</x-slot>

    <div class="mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('alert-policies.show', $alertPolicy) }}" class="text-gray-400 hover:text-gray-500">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Alert Policy</h1>
                <p class="mt-1 text-sm text-gray-500">Update the alert policy settings</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('alert-policies.update', $alertPolicy) }}">
        @csrf
        @method('PUT')

        <div class="space-y-8">
            {{-- Basic Information --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Basic Information</h3>
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                        <div class="sm:col-span-4">
                            <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Policy Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $alertPolicy->name) }}" required
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 @error('name') ring-red-300 @enderror">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-6">
                            <label for="description" class="block text-sm font-medium leading-6 text-gray-900">Description</label>
                            <textarea name="description" id="description" rows="2"
                                      class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">{{ old('description', $alertPolicy->description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Trigger Conditions --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Trigger Conditions</h3>
                    <p class="mt-1 text-sm text-gray-500">Select when this policy should trigger alerts</p>
                    @error('trigger_on')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @php $selectedTriggers = old('trigger_on', $alertPolicy->trigger_on ?? []); @endphp
                    <div class="mt-6 space-y-4">
                        <label class="flex items-start">
                            <input type="checkbox" name="trigger_on[]" value="downtime"
                                   {{ in_array('downtime', $selectedTriggers) ? 'checked' : '' }}
                                   class="mt-0.5 h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                            <div class="ml-3">
                                <span class="text-sm font-medium text-gray-900">Downtime</span>
                                <p class="text-sm text-gray-500">Alert when a monitor goes down</p>
                            </div>
                        </label>
                        <label class="flex items-start">
                            <input type="checkbox" name="trigger_on[]" value="degraded"
                                   {{ in_array('degraded', $selectedTriggers) ? 'checked' : '' }}
                                   class="mt-0.5 h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                            <div class="ml-3">
                                <span class="text-sm font-medium text-gray-900">Degraded Performance</span>
                                <p class="text-sm text-gray-500">Alert when response time exceeds threshold</p>
                            </div>
                        </label>
                        <label class="flex items-start">
                            <input type="checkbox" name="trigger_on[]" value="ssl_expiry"
                                   {{ in_array('ssl_expiry', $selectedTriggers) ? 'checked' : '' }}
                                   class="mt-0.5 h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                            <div class="ml-3">
                                <span class="text-sm font-medium text-gray-900">SSL Certificate Expiry</span>
                                <p class="text-sm text-gray-500">Alert before SSL certificate expires</p>
                            </div>
                        </label>
                        <label class="flex items-start">
                            <input type="checkbox" name="trigger_on[]" value="ssl_error"
                                   {{ in_array('ssl_error', $selectedTriggers) ? 'checked' : '' }}
                                   class="mt-0.5 h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                            <div class="ml-3">
                                <span class="text-sm font-medium text-gray-900">SSL Error</span>
                                <p class="text-sm text-gray-500">Alert on SSL certificate errors</p>
                            </div>
                        </label>
                        <label class="flex items-start">
                            <input type="checkbox" name="trigger_on[]" value="recovery"
                                   {{ in_array('recovery', $selectedTriggers) ? 'checked' : '' }}
                                   class="mt-0.5 h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                            <div class="ml-3">
                                <span class="text-sm font-medium text-gray-900">Recovery</span>
                                <p class="text-sm text-gray-500">Alert when a monitor recovers</p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Alert Settings --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Alert Settings</h3>
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="consecutive_failures" class="block text-sm font-medium leading-6 text-gray-900">Consecutive Failures</label>
                            <select name="consecutive_failures" id="consecutive_failures"
                                    class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                @for($i = 1; $i <= 10; $i++)
                                    <option value="{{ $i }}" {{ old('consecutive_failures', $alertPolicy->consecutive_failures) == $i ? 'selected' : '' }}>{{ $i }} failure{{ $i > 1 ? 's' : '' }}</option>
                                @endfor
                            </select>
                            <p class="mt-2 text-sm text-gray-500">Number of failures before alerting</p>
                        </div>

                        <div class="sm:col-span-3">
                            <label for="cooldown_minutes" class="block text-sm font-medium leading-6 text-gray-900">Cooldown Period</label>
                            <select name="cooldown_minutes" id="cooldown_minutes"
                                    class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                <option value="5" {{ old('cooldown_minutes', $alertPolicy->cooldown_minutes) == 5 ? 'selected' : '' }}>5 minutes</option>
                                <option value="15" {{ old('cooldown_minutes', $alertPolicy->cooldown_minutes) == 15 ? 'selected' : '' }}>15 minutes</option>
                                <option value="30" {{ old('cooldown_minutes', $alertPolicy->cooldown_minutes) == 30 ? 'selected' : '' }}>30 minutes</option>
                                <option value="60" {{ old('cooldown_minutes', $alertPolicy->cooldown_minutes) == 60 ? 'selected' : '' }}>1 hour</option>
                                <option value="120" {{ old('cooldown_minutes', $alertPolicy->cooldown_minutes) == 120 ? 'selected' : '' }}>2 hours</option>
                                <option value="240" {{ old('cooldown_minutes', $alertPolicy->cooldown_minutes) == 240 ? 'selected' : '' }}>4 hours</option>
                                <option value="720" {{ old('cooldown_minutes', $alertPolicy->cooldown_minutes) == 720 ? 'selected' : '' }}>12 hours</option>
                                <option value="1440" {{ old('cooldown_minutes', $alertPolicy->cooldown_minutes) == 1440 ? 'selected' : '' }}>24 hours</option>
                            </select>
                            <p class="mt-2 text-sm text-gray-500">Minimum time between repeated alerts</p>
                        </div>

                        <div class="sm:col-span-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_enabled" value="1"
                                       {{ old('is_enabled', $alertPolicy->is_enabled) ? 'checked' : '' }}
                                       class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                <span class="ml-2 text-sm text-gray-900">Enable this policy</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Alert Channels --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Alert Channels</h3>
                    <p class="mt-1 text-sm text-gray-500">Select which channels should receive alerts from this policy</p>
                    @error('channel_ids')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @php $selectedChannels = old('channel_ids', $alertPolicy->channels->pluck('id')->toArray()); @endphp
                    <div class="mt-6 space-y-3">
                        @forelse($alertChannels as $channel)
                            <label class="flex items-center p-3 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                                <input type="checkbox" name="channel_ids[]" value="{{ $channel->id }}"
                                       {{ in_array($channel->id, $selectedChannels) ? 'checked' : '' }}
                                       class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                <div class="ml-3 flex-1">
                                    <span class="text-sm font-medium text-gray-900">{{ $channel->name }}</span>
                                </div>
                                <span class="inline-flex items-center rounded-md bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">
                                    {{ ucfirst($channel->type) }}
                                </span>
                            </label>
                        @empty
                            <p class="text-sm text-gray-500">
                                No alert channels configured.
                                <a href="{{ route('alert-channels.create') }}" class="text-primary-600 hover:text-primary-500">Create one first</a>.
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Form actions --}}
        <div class="mt-6 flex items-center justify-end gap-x-4">
            <a href="{{ route('alert-policies.show', $alertPolicy) }}" class="text-sm font-semibold leading-6 text-gray-900">Cancel</a>
            <button type="submit" class="rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                Update Policy
            </button>
        </div>
    </form>
</x-app-layout>
