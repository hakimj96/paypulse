<x-app-layout>
    <x-slot name="title">Edit Scheduled Report</x-slot>

    <div class="max-w-2xl">
        <div class="mb-8">
            <a href="{{ route('reports.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700">
                <svg class="mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
                Back to Reports
            </a>
            <h1 class="mt-4 text-2xl font-semibold leading-6 text-gray-900">Edit Scheduled Report</h1>
            <p class="mt-2 text-sm text-gray-500">Update the settings for your scheduled report.</p>
        </div>

        <form method="POST" action="{{ route('reports.update', $report) }}" class="space-y-6" x-data="{
            frequency: '{{ $report->frequency }}',
            recipients: {{ json_encode($report->recipients ?: ['']) }},
            addRecipient() {
                this.recipients.push('');
            },
            removeRecipient(index) {
                this.recipients.splice(index, 1);
            }
        }">
            @csrf
            @method('PUT')

            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6 space-y-6">
                    {{-- Basic Info --}}
                    <div>
                        <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Report Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $report->name) }}" required
                               class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ $report->is_active ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                            <span class="ml-2 text-sm text-gray-700">Active (report will be sent on schedule)</span>
                        </label>
                    </div>

                    {{-- Report Type --}}
                    <div>
                        <label class="block text-sm font-medium leading-6 text-gray-900">Report Content</label>
                        <div class="mt-2 space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="report_type[]" value="all" class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600"
                                    {{ in_array('all', $report->report_type ?? []) ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-700">All (Complete report)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="report_type[]" value="uptime" class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600"
                                    {{ in_array('uptime', $report->report_type ?? []) ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-700">Uptime Summary</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="report_type[]" value="incidents" class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600"
                                    {{ in_array('incidents', $report->report_type ?? []) ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-700">Incidents</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="report_type[]" value="response_time" class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600"
                                    {{ in_array('response_time', $report->report_type ?? []) ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-700">Response Time Analytics</span>
                            </label>
                        </div>
                        @error('report_type')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Frequency --}}
                    <div>
                        <label class="block text-sm font-medium leading-6 text-gray-900">Frequency</label>
                        <select name="frequency" x-model="frequency" class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                            <option value="daily" {{ $report->frequency === 'daily' ? 'selected' : '' }}>Daily</option>
                            <option value="weekly" {{ $report->frequency === 'weekly' ? 'selected' : '' }}>Weekly</option>
                            <option value="monthly" {{ $report->frequency === 'monthly' ? 'selected' : '' }}>Monthly</option>
                        </select>
                    </div>

                    {{-- Day of Week (for weekly) --}}
                    <div x-show="frequency === 'weekly'" x-cloak>
                        <label class="block text-sm font-medium leading-6 text-gray-900">Day of Week</label>
                        <select name="day_of_week" class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                            @foreach(['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] as $day)
                                <option value="{{ $day }}" {{ $report->day_of_week === $day ? 'selected' : '' }}>{{ ucfirst($day) }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Day of Month (for monthly) --}}
                    <div x-show="frequency === 'monthly'" x-cloak>
                        <label class="block text-sm font-medium leading-6 text-gray-900">Day of Month</label>
                        <select name="day_of_month" class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                            @for($i = 1; $i <= 28; $i++)
                                <option value="{{ $i }}" {{ $report->day_of_month == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    {{-- Time --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium leading-6 text-gray-900">Time</label>
                            <input type="time" name="time_of_day" value="{{ old('time_of_day', $report->time_of_day?->format('H:i')) }}" required
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>
                        <div>
                            <label class="block text-sm font-medium leading-6 text-gray-900">Timezone</label>
                            <select name="timezone" class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                @foreach(['UTC', 'America/New_York', 'America/Chicago', 'America/Denver', 'America/Los_Angeles', 'Europe/London', 'Europe/Paris', 'Asia/Tokyo', 'Asia/Singapore', 'Australia/Sydney'] as $tz)
                                    <option value="{{ $tz }}" {{ $report->timezone === $tz ? 'selected' : '' }}>{{ $tz }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Monitors --}}
                    <div>
                        <label class="block text-sm font-medium leading-6 text-gray-900">Monitors</label>
                        <p class="text-sm text-gray-500">Leave all unchecked to include all monitors.</p>
                        <div class="mt-2 max-h-48 overflow-y-auto border rounded-md p-2 space-y-1">
                            @foreach($monitors as $monitor)
                                <label class="flex items-center">
                                    <input type="checkbox" name="monitor_ids[]" value="{{ $monitor->id }}"
                                           {{ in_array($monitor->id, $report->monitor_ids ?? []) ? 'checked' : '' }}
                                           class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                    <span class="ml-2 text-sm text-gray-700">{{ $monitor->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Recipients --}}
                    <div>
                        <label class="block text-sm font-medium leading-6 text-gray-900">Recipients</label>
                        <div class="mt-2 space-y-2">
                            <template x-for="(email, index) in recipients" :key="index">
                                <div class="flex gap-2">
                                    <input type="email" :name="'recipients[' + index + ']'" x-model="recipients[index]" required
                                           class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6"
                                           placeholder="email@example.com">
                                    <button type="button" @click="removeRecipient(index)" x-show="recipients.length > 1"
                                            class="inline-flex items-center rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                        <button type="button" @click="addRecipient()" class="mt-2 text-sm text-primary-600 hover:text-primary-500">
                            + Add another recipient
                        </button>
                        @error('recipients')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Format --}}
                    <div>
                        <label class="block text-sm font-medium leading-6 text-gray-900">Report Format</label>
                        <select name="format" class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                            <option value="html" {{ $report->format === 'html' ? 'selected' : '' }}>HTML Email</option>
                            <option value="csv" {{ $report->format === 'csv' ? 'selected' : '' }}>CSV Attachment</option>
                        </select>
                    </div>
                </div>

                <div class="bg-gray-50 px-4 py-3 text-right sm:px-6 rounded-b-lg">
                    <button type="submit" class="inline-flex justify-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                        Update Report
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
