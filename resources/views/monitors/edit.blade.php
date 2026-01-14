<x-app-layout>
    <x-slot name="title">Edit {{ $monitor->name }}</x-slot>

    {{-- Page header --}}
    <div class="mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('monitors.show', $monitor) }}" class="text-gray-400 hover:text-gray-500">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Monitor</h1>
                <p class="mt-1 text-sm text-gray-500">{{ $monitor->name }}</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('monitors.update', $monitor) }}" x-data="{ type: '{{ $monitor->type }}', authType: '{{ $monitor->auth_type }}', bodyType: '{{ $monitor->body_type }}' }">
        @csrf
        @method('PUT')

        <div class="space-y-8">
            {{-- Basic Information --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Basic Information</h3>
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Monitor Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $monitor->name) }}" required
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 @error('name') ring-red-300 @enderror">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-3">
                            <label for="type" class="block text-sm font-medium leading-6 text-gray-900">Monitor Type</label>
                            <select name="type" id="type" x-model="type"
                                    class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                <option value="http" {{ $monitor->type === 'http' ? 'selected' : '' }}>HTTP(S)</option>
                                <option value="tcp" {{ $monitor->type === 'tcp' ? 'selected' : '' }}>TCP Port</option>
                                <option value="ping" {{ $monitor->type === 'ping' ? 'selected' : '' }}>Ping (ICMP)</option>
                                <option value="dns" {{ $monitor->type === 'dns' ? 'selected' : '' }}>DNS</option>
                                <option value="ssl" {{ $monitor->type === 'ssl' ? 'selected' : '' }}>SSL Certificate</option>
                            </select>
                        </div>

                        <div class="sm:col-span-6">
                            <label for="url" class="block text-sm font-medium leading-6 text-gray-900">URL / Host</label>
                            <input type="text" name="url" id="url" value="{{ old('url', $monitor->url) }}" required
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 @error('url') ring-red-300 @enderror">
                            @error('url')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- HTTP Settings --}}
            <div x-show="type === 'http'" x-cloak class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">HTTP Settings</h3>
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                        <div class="sm:col-span-2">
                            <label for="method" class="block text-sm font-medium leading-6 text-gray-900">Request Method</label>
                            <select name="method" id="method"
                                    class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                @foreach(['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD'] as $method)
                                    <option value="{{ $method }}" {{ old('method', $monitor->method) === $method ? 'selected' : '' }}>{{ $method }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="body_type" class="block text-sm font-medium leading-6 text-gray-900">Request Body</label>
                            <select name="body_type" id="body_type" x-model="bodyType"
                                    class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                <option value="none">None</option>
                                <option value="json">JSON</option>
                                <option value="form">Form Data</option>
                                <option value="raw">Raw</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="auth_type" class="block text-sm font-medium leading-6 text-gray-900">Authentication</label>
                            <select name="auth_type" id="auth_type" x-model="authType"
                                    class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                <option value="none">None</option>
                                <option value="basic">Basic Auth</option>
                                <option value="bearer">Bearer Token</option>
                                <option value="api_key">API Key</option>
                            </select>
                        </div>

                        <div x-show="bodyType !== 'none'" x-cloak class="sm:col-span-6">
                            <label for="body" class="block text-sm font-medium leading-6 text-gray-900">Request Body</label>
                            <textarea name="body" id="body" rows="4"
                                      class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">{{ old('body', $monitor->body) }}</textarea>
                        </div>

                        <div class="sm:col-span-6">
                            <div class="flex items-center gap-6">
                                <label class="flex items-center">
                                    <input type="checkbox" name="verify_ssl" value="1" {{ old('verify_ssl', $monitor->verify_ssl) ? 'checked' : '' }}
                                           class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                    <span class="ml-2 text-sm text-gray-900">Verify SSL Certificate</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="follow_redirects" value="1" {{ old('follow_redirects', $monitor->follow_redirects) ? 'checked' : '' }}
                                           class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                    <span class="ml-2 text-sm text-gray-900">Follow Redirects</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Check Settings --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Check Settings</h3>
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                        <div class="sm:col-span-2">
                            <label for="check_interval_seconds" class="block text-sm font-medium leading-6 text-gray-900">Check Interval</label>
                            <select name="check_interval_seconds" id="check_interval_seconds"
                                    class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                @foreach([60 => '1 minute', 180 => '3 minutes', 300 => '5 minutes', 600 => '10 minutes', 900 => '15 minutes', 1800 => '30 minutes', 3600 => '1 hour'] as $value => $label)
                                    <option value="{{ $value }}" {{ old('check_interval_seconds', $monitor->check_interval_seconds) == $value ? 'selected' : '' }}>Every {{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="timeout_seconds" class="block text-sm font-medium leading-6 text-gray-900">Timeout</label>
                            <select name="timeout_seconds" id="timeout_seconds"
                                    class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                @foreach([5, 10, 15, 30, 60] as $seconds)
                                    <option value="{{ $seconds }}" {{ old('timeout_seconds', $monitor->timeout_seconds) == $seconds ? 'selected' : '' }}>{{ $seconds }} seconds</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-6">
                            <label class="block text-sm font-medium leading-6 text-gray-900 mb-2">Monitoring Regions</label>
                            <div class="flex flex-wrap gap-4">
                                @foreach(config('regions', ['my' => ['name' => 'Malaysia', 'code' => 'MY']]) as $code => $region)
                                    <label class="flex items-center">
                                        <input type="checkbox" name="regions[]" value="{{ $code }}"
                                               {{ in_array($code, old('regions', $monitor->regions ?? ['my'])) ? 'checked' : '' }}
                                               class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                        <span class="ml-2 text-sm text-gray-900">{{ $region['name'] ?? strtoupper($code) }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Notes --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Additional Information</h3>
                    <div class="mt-6">
                        <label for="notes" class="block text-sm font-medium leading-6 text-gray-900">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                                  class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">{{ old('notes', $monitor->notes) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Danger Zone --}}
            <div class="bg-white shadow sm:rounded-lg border border-red-200">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-red-900">Danger Zone</h3>
                    <div class="mt-4">
                        <form method="POST" action="{{ route('monitors.destroy', $monitor) }}" onsubmit="return confirm('Are you sure you want to delete this monitor? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">
                                Delete Monitor
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form actions --}}
        <div class="mt-6 flex items-center justify-end gap-x-4">
            <a href="{{ route('monitors.show', $monitor) }}" class="text-sm font-semibold leading-6 text-gray-900">Cancel</a>
            <button type="submit" class="rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                Save Changes
            </button>
        </div>
    </form>
</x-app-layout>
