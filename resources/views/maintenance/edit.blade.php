<x-app-layout>
    <x-slot name="title">Edit {{ $maintenance->name }}</x-slot>

    <div class="mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('maintenance.show', $maintenance) }}" class="text-gray-400 hover:text-gray-500">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Maintenance Window</h1>
                <p class="mt-1 text-sm text-gray-500">Update the maintenance window details</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('maintenance.update', $maintenance) }}" x-data="{ isRecurring: {{ $maintenance->is_recurring ? 'true' : 'false' }} }">
        @csrf
        @method('PUT')

        <div class="space-y-8">
            {{-- Basic Information --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Basic Information</h3>
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                        <div class="sm:col-span-6">
                            <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Maintenance Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $maintenance->name) }}" required
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 @error('name') ring-red-300 @enderror">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-6">
                            <label for="description" class="block text-sm font-medium leading-6 text-gray-900">Description</label>
                            <textarea name="description" id="description" rows="3"
                                      class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 @error('description') ring-red-300 @enderror">{{ old('description', $maintenance->description) }}</textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Schedule --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Schedule</h3>
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="starts_at" class="block text-sm font-medium leading-6 text-gray-900">Start Date & Time</label>
                            <input type="datetime-local" name="starts_at" id="starts_at"
                                   value="{{ old('starts_at', $maintenance->starts_at->format('Y-m-d\TH:i')) }}" required
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 @error('starts_at') ring-red-300 @enderror">
                            @error('starts_at')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-3">
                            <label for="ends_at" class="block text-sm font-medium leading-6 text-gray-900">End Date & Time</label>
                            <input type="datetime-local" name="ends_at" id="ends_at"
                                   value="{{ old('ends_at', $maintenance->ends_at->format('Y-m-d\TH:i')) }}" required
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 @error('ends_at') ring-red-300 @enderror">
                            @error('ends_at')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_recurring" value="1" x-model="isRecurring"
                                       {{ old('is_recurring', $maintenance->is_recurring) ? 'checked' : '' }}
                                       class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                <span class="ml-2 text-sm text-gray-900">This is a recurring maintenance</span>
                            </label>
                        </div>

                        <div x-show="isRecurring" x-cloak class="sm:col-span-6">
                            <label for="recurrence_frequency" class="block text-sm font-medium leading-6 text-gray-900">Recurrence Frequency</label>
                            <select name="recurrence_rule[frequency]" id="recurrence_frequency"
                                    class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                <option value="daily" {{ old('recurrence_rule.frequency', $maintenance->recurrence_rule['frequency'] ?? '') === 'daily' ? 'selected' : '' }}>Daily</option>
                                <option value="weekly" {{ old('recurrence_rule.frequency', $maintenance->recurrence_rule['frequency'] ?? 'weekly') === 'weekly' ? 'selected' : '' }}>Weekly</option>
                                <option value="monthly" {{ old('recurrence_rule.frequency', $maintenance->recurrence_rule['frequency'] ?? '') === 'monthly' ? 'selected' : '' }}>Monthly</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Affected Monitors --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Affected Monitors</h3>
                    <p class="mt-1 text-sm text-gray-500">Select the monitors that will be affected by this maintenance window</p>
                    @error('monitor_ids')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <div class="mt-6 space-y-3">
                        @php $selectedMonitors = old('monitor_ids', $maintenance->monitors->pluck('id')->toArray()); @endphp
                        @forelse($monitors as $monitor)
                            <label class="flex items-center p-3 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                                <input type="checkbox" name="monitor_ids[]" value="{{ $monitor->id }}"
                                       {{ in_array($monitor->id, $selectedMonitors) ? 'checked' : '' }}
                                       class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                <div class="ml-3 flex-1">
                                    <span class="text-sm font-medium text-gray-900">{{ $monitor->name }}</span>
                                    <span class="ml-2 text-sm text-gray-500">{{ $monitor->url }}</span>
                                </div>
                                <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium
                                    {{ $monitor->status === 'up' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $monitor->status === 'down' ? 'bg-red-100 text-red-700' : '' }}
                                    {{ $monitor->status === 'paused' ? 'bg-gray-100 text-gray-700' : '' }}
                                    {{ $monitor->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                                    {{ ucfirst($monitor->status) }}
                                </span>
                            </label>
                        @empty
                            <p class="text-sm text-gray-500">No monitors found.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Options --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Options</h3>
                    <div class="mt-6 space-y-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="suppress_alerts" value="1"
                                   {{ old('suppress_alerts', $maintenance->suppress_alerts) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                            <span class="ml-2 text-sm text-gray-900">Suppress alerts during maintenance</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="show_on_status_page" value="1"
                                   {{ old('show_on_status_page', $maintenance->show_on_status_page) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                            <span class="ml-2 text-sm text-gray-900">Show maintenance on public status page</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form actions --}}
        <div class="mt-6 flex items-center justify-end gap-x-4">
            <a href="{{ route('maintenance.show', $maintenance) }}" class="text-sm font-semibold leading-6 text-gray-900">Cancel</a>
            <button type="submit" class="rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                Update Maintenance
            </button>
        </div>
    </form>
</x-app-layout>
