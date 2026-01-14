<x-admin-layout>
    <x-slot name="title">System Settings</x-slot>

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">System Settings</h1>
            <p class="mt-1 text-sm text-gray-500">Configure global application settings</p>
        </div>
        <form method="POST" action="{{ route('admin.settings.clear-cache') }}">
            @csrf
            <button type="submit" class="rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-200">
                Clear Cache
            </button>
        </form>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="space-y-8">
            {{-- General Settings --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">General Settings</h3>
                    <p class="mt-1 text-sm text-gray-500">Basic application configuration</p>

                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-2">
                        @foreach($settings['general'] as $key => $setting)
                            <div class="{{ $setting['type'] === 'boolean' ? 'sm:col-span-2' : '' }}">
                                @if($setting['type'] === 'boolean')
                                    <label class="flex items-center">
                                        <input type="checkbox" name="settings[{{ $key }}]" value="1"
                                               {{ $setting['value'] ? 'checked' : '' }}
                                               class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                        <span class="ml-2 text-sm font-medium text-gray-900">{{ $setting['label'] }}</span>
                                    </label>
                                    <p class="mt-1 ml-6 text-xs text-gray-500">{{ $setting['description'] }}</p>
                                @else
                                    <label for="{{ $key }}" class="block text-sm font-medium leading-6 text-gray-900">{{ $setting['label'] }}</label>
                                    <input type="{{ $setting['type'] === 'integer' ? 'number' : 'text' }}"
                                           name="settings[{{ $key }}]" id="{{ $key }}"
                                           value="{{ $setting['value'] }}"
                                           class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                    <p class="mt-1 text-xs text-gray-500">{{ $setting['description'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Monitoring Settings --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Monitoring Settings</h3>
                    <p class="mt-1 text-sm text-gray-500">Configure monitoring behavior and limits</p>

                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-2">
                        @foreach($settings['monitoring'] as $key => $setting)
                            <div class="{{ $setting['type'] === 'boolean' ? 'sm:col-span-2' : '' }}">
                                @if($setting['type'] === 'boolean')
                                    <label class="flex items-center">
                                        <input type="checkbox" name="settings[{{ $key }}]" value="1"
                                               {{ $setting['value'] ? 'checked' : '' }}
                                               class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                        <span class="ml-2 text-sm font-medium text-gray-900">{{ $setting['label'] }}</span>
                                    </label>
                                    <p class="mt-1 ml-6 text-xs text-gray-500">{{ $setting['description'] }}</p>
                                @else
                                    <label for="{{ $key }}" class="block text-sm font-medium leading-6 text-gray-900">{{ $setting['label'] }}</label>
                                    <input type="{{ $setting['type'] === 'integer' ? 'number' : 'text' }}"
                                           name="settings[{{ $key }}]" id="{{ $key }}"
                                           value="{{ $setting['value'] }}"
                                           class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                    <p class="mt-1 text-xs text-gray-500">{{ $setting['description'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Alert Settings --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Alert Settings</h3>
                    <p class="mt-1 text-sm text-gray-500">Configure alert notification behavior</p>

                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-2">
                        @foreach($settings['alerts'] as $key => $setting)
                            <div class="{{ $setting['type'] === 'boolean' ? 'sm:col-span-2' : '' }}">
                                @if($setting['type'] === 'boolean')
                                    <label class="flex items-center">
                                        <input type="checkbox" name="settings[{{ $key }}]" value="1"
                                               {{ $setting['value'] ? 'checked' : '' }}
                                               class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                        <span class="ml-2 text-sm font-medium text-gray-900">{{ $setting['label'] }}</span>
                                    </label>
                                    <p class="mt-1 ml-6 text-xs text-gray-500">{{ $setting['description'] }}</p>
                                @else
                                    <label for="{{ $key }}" class="block text-sm font-medium leading-6 text-gray-900">{{ $setting['label'] }}</label>
                                    <input type="{{ $setting['type'] === 'integer' ? 'number' : 'text' }}"
                                           name="settings[{{ $key }}]" id="{{ $key }}"
                                           value="{{ $setting['value'] }}"
                                           class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                    <p class="mt-1 text-xs text-gray-500">{{ $setting['description'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Plan Limits Settings --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Plan Limits</h3>
                    <p class="mt-1 text-sm text-gray-500">Default limits for different plan tiers</p>

                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-2">
                        @foreach($settings['limits'] as $key => $setting)
                            <div class="{{ $setting['type'] === 'boolean' ? 'sm:col-span-2' : '' }}">
                                @if($setting['type'] === 'boolean')
                                    <label class="flex items-center">
                                        <input type="checkbox" name="settings[{{ $key }}]" value="1"
                                               {{ $setting['value'] ? 'checked' : '' }}
                                               class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                        <span class="ml-2 text-sm font-medium text-gray-900">{{ $setting['label'] }}</span>
                                    </label>
                                    <p class="mt-1 ml-6 text-xs text-gray-500">{{ $setting['description'] }}</p>
                                @else
                                    <label for="{{ $key }}" class="block text-sm font-medium leading-6 text-gray-900">{{ $setting['label'] }}</label>
                                    <input type="{{ $setting['type'] === 'integer' ? 'number' : 'text' }}"
                                           name="settings[{{ $key }}]" id="{{ $key }}"
                                           value="{{ $setting['value'] }}"
                                           class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                    <p class="mt-1 text-xs text-gray-500">{{ $setting['description'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Security Settings --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Security Settings</h3>
                    <p class="mt-1 text-sm text-gray-500">Configure security and access controls</p>

                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-2">
                        @foreach($settings['security'] as $key => $setting)
                            <div class="{{ $setting['type'] === 'boolean' ? 'sm:col-span-2' : '' }}">
                                @if($setting['type'] === 'boolean')
                                    <label class="flex items-center">
                                        <input type="checkbox" name="settings[{{ $key }}]" value="1"
                                               {{ $setting['value'] ? 'checked' : '' }}
                                               class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                        <span class="ml-2 text-sm font-medium text-gray-900">{{ $setting['label'] }}</span>
                                    </label>
                                    <p class="mt-1 ml-6 text-xs text-gray-500">{{ $setting['description'] }}</p>
                                @else
                                    <label for="{{ $key }}" class="block text-sm font-medium leading-6 text-gray-900">{{ $setting['label'] }}</label>
                                    <input type="{{ $setting['type'] === 'integer' ? 'number' : 'text' }}"
                                           name="settings[{{ $key }}]" id="{{ $key }}"
                                           value="{{ $setting['value'] }}"
                                           class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                    <p class="mt-1 text-xs text-gray-500">{{ $setting['description'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-4">
            <button type="submit" class="rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                Save Settings
            </button>
        </div>
    </form>
</x-admin-layout>
