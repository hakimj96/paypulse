<x-app-layout>
    <x-slot name="title">Add Monitor</x-slot>

    {{-- Page header --}}
    <div class="mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('monitors.index') }}" class="text-gray-400 hover:text-gray-500">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Add Monitor</h1>
                <p class="mt-1 text-sm text-gray-500">Create a new monitor to track your API or service</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('monitors.store') }}" x-data="{ type: 'http', authType: 'none', bodyType: 'none' }">
        @csrf

        <div class="space-y-8">
            {{-- Basic Information --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Basic Information</h3>
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Monitor Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                   placeholder="My API Health Check"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 @error('name') ring-red-300 @enderror">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-3">
                            <label for="type" class="block text-sm font-medium leading-6 text-gray-900">Monitor Type</label>
                            <select name="type" id="type" x-model="type"
                                    class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                <option value="http">HTTP(S)</option>
                                <option value="tcp">TCP Port</option>
                                <option value="ping">Ping (ICMP)</option>
                                <option value="dns">DNS</option>
                                <option value="ssl">SSL Certificate</option>
                            </select>
                        </div>

                        <div class="sm:col-span-6">
                            <label for="url" class="block text-sm font-medium leading-6 text-gray-900">URL / Host</label>
                            <input type="text" name="url" id="url" value="{{ old('url') }}" required
                                   placeholder="https://api.example.com/health"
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
                                <option value="GET" {{ old('method', 'GET') === 'GET' ? 'selected' : '' }}>GET</option>
                                <option value="POST" {{ old('method') === 'POST' ? 'selected' : '' }}>POST</option>
                                <option value="PUT" {{ old('method') === 'PUT' ? 'selected' : '' }}>PUT</option>
                                <option value="PATCH" {{ old('method') === 'PATCH' ? 'selected' : '' }}>PATCH</option>
                                <option value="DELETE" {{ old('method') === 'DELETE' ? 'selected' : '' }}>DELETE</option>
                                <option value="HEAD" {{ old('method') === 'HEAD' ? 'selected' : '' }}>HEAD</option>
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
                                      placeholder='{"key": "value"}'
                                      class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">{{ old('body') }}</textarea>
                        </div>

                        {{-- Auth config fields --}}
                        <div x-show="authType === 'basic'" x-cloak class="sm:col-span-3">
                            <label for="auth_username" class="block text-sm font-medium leading-6 text-gray-900">Username</label>
                            <input type="text" name="auth_config[username]" id="auth_username"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>
                        <div x-show="authType === 'basic'" x-cloak class="sm:col-span-3">
                            <label for="auth_password" class="block text-sm font-medium leading-6 text-gray-900">Password</label>
                            <input type="password" name="auth_config[password]" id="auth_password"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>
                        <div x-show="authType === 'bearer'" x-cloak class="sm:col-span-6">
                            <label for="auth_token" class="block text-sm font-medium leading-6 text-gray-900">Bearer Token</label>
                            <input type="text" name="auth_config[token]" id="auth_token"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>
                        <div x-show="authType === 'api_key'" x-cloak class="sm:col-span-3">
                            <label for="auth_header" class="block text-sm font-medium leading-6 text-gray-900">Header Name</label>
                            <input type="text" name="auth_config[header]" id="auth_header" placeholder="X-API-Key"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>
                        <div x-show="authType === 'api_key'" x-cloak class="sm:col-span-3">
                            <label for="auth_key" class="block text-sm font-medium leading-6 text-gray-900">API Key</label>
                            <input type="text" name="auth_config[key]" id="auth_key"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>

                        <div class="sm:col-span-6">
                            <div class="flex items-center gap-6">
                                <label class="flex items-center">
                                    <input type="checkbox" name="verify_ssl" value="1" {{ old('verify_ssl', true) ? 'checked' : '' }}
                                           class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                    <span class="ml-2 text-sm text-gray-900">Verify SSL Certificate</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="follow_redirects" value="1" {{ old('follow_redirects', true) ? 'checked' : '' }}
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
                                <option value="60" {{ old('check_interval_seconds') == 60 ? 'selected' : '' }}>Every 1 minute</option>
                                <option value="180" {{ old('check_interval_seconds') == 180 ? 'selected' : '' }}>Every 3 minutes</option>
                                <option value="300" {{ old('check_interval_seconds', 300) == 300 ? 'selected' : '' }}>Every 5 minutes</option>
                                <option value="600" {{ old('check_interval_seconds') == 600 ? 'selected' : '' }}>Every 10 minutes</option>
                                <option value="900" {{ old('check_interval_seconds') == 900 ? 'selected' : '' }}>Every 15 minutes</option>
                                <option value="1800" {{ old('check_interval_seconds') == 1800 ? 'selected' : '' }}>Every 30 minutes</option>
                                <option value="3600" {{ old('check_interval_seconds') == 3600 ? 'selected' : '' }}>Every 1 hour</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="timeout_seconds" class="block text-sm font-medium leading-6 text-gray-900">Timeout</label>
                            <select name="timeout_seconds" id="timeout_seconds"
                                    class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                <option value="5" {{ old('timeout_seconds') == 5 ? 'selected' : '' }}>5 seconds</option>
                                <option value="10" {{ old('timeout_seconds') == 10 ? 'selected' : '' }}>10 seconds</option>
                                <option value="15" {{ old('timeout_seconds') == 15 ? 'selected' : '' }}>15 seconds</option>
                                <option value="30" {{ old('timeout_seconds', 30) == 30 ? 'selected' : '' }}>30 seconds</option>
                                <option value="60" {{ old('timeout_seconds') == 60 ? 'selected' : '' }}>60 seconds</option>
                            </select>
                        </div>

                        <div class="sm:col-span-6">
                            <label class="block text-sm font-medium leading-6 text-gray-900 mb-2">Monitoring Regions</label>
                            <div class="flex flex-wrap gap-4">
                                @foreach(config('regions', ['my' => ['name' => 'Malaysia', 'code' => 'MY']]) as $code => $region)
                                    <label class="flex items-center">
                                        <input type="checkbox" name="regions[]" value="{{ $code }}"
                                               {{ in_array($code, old('regions', ['my'])) ? 'checked' : '' }}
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
                                  placeholder="Any additional notes about this monitor..."
                                  class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form actions --}}
        <div class="mt-6 flex items-center justify-end gap-x-4">
            <a href="{{ route('monitors.index') }}" class="text-sm font-semibold leading-6 text-gray-900">Cancel</a>
            <button type="submit" class="rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                Create Monitor
            </button>
        </div>
    </form>
</x-app-layout>
