<x-app-layout>
    <x-slot name="title">Edit {{ $statusPage->name }}</x-slot>

    <div class="mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('status-pages.show', $statusPage) }}" class="text-gray-400 hover:text-gray-500">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Status Page</h1>
                <p class="mt-1 text-sm text-gray-500">Update your status page settings</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('status-pages.update', $statusPage) }}">
        @csrf
        @method('PUT')

        <div class="space-y-8">
            {{-- Basic Information --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Basic Information</h3>
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Page Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $statusPage->name) }}" required
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 @error('name') ring-red-300 @enderror">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-3">
                            <label for="slug" class="block text-sm font-medium leading-6 text-gray-900">URL Slug</label>
                            <div class="mt-2 flex rounded-md shadow-sm">
                                <span class="inline-flex items-center rounded-l-md border border-r-0 border-gray-300 px-3 text-gray-500 sm:text-sm">/status/</span>
                                <input type="text" name="slug" id="slug" value="{{ old('slug', $statusPage->slug) }}" required
                                       pattern="[a-z0-9-]+"
                                       class="block w-full min-w-0 flex-1 rounded-none rounded-r-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 @error('slug') ring-red-300 @enderror">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Only lowercase letters, numbers, and hyphens</p>
                            @error('slug')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-6">
                            <label for="custom_domain" class="block text-sm font-medium leading-6 text-gray-900">Custom Domain (Optional)</label>
                            <input type="text" name="custom_domain" id="custom_domain" value="{{ old('custom_domain', $statusPage->custom_domain) }}"
                                   placeholder="status.yourcompany.com"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 @error('custom_domain') ring-red-300 @enderror">
                            @error('custom_domain')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Branding --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Branding</h3>
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="logo_url" class="block text-sm font-medium leading-6 text-gray-900">Logo URL</label>
                            <input type="url" name="logo_url" id="logo_url" value="{{ old('logo_url', $statusPage->logo_url) }}"
                                   placeholder="https://example.com/logo.png"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 @error('logo_url') ring-red-300 @enderror">
                            @error('logo_url')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-3">
                            <label for="favicon_url" class="block text-sm font-medium leading-6 text-gray-900">Favicon URL</label>
                            <input type="url" name="favicon_url" id="favicon_url" value="{{ old('favicon_url', $statusPage->favicon_url) }}"
                                   placeholder="https://example.com/favicon.ico"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 @error('favicon_url') ring-red-300 @enderror">
                            @error('favicon_url')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="primary_color" class="block text-sm font-medium leading-6 text-gray-900">Primary Color</label>
                            <div class="mt-2 flex items-center gap-2">
                                <input type="color" name="primary_color" id="primary_color" value="{{ old('primary_color', $statusPage->primary_color) }}"
                                       class="h-9 w-14 cursor-pointer rounded border border-gray-300">
                                <input type="text" id="primary_color_text" value="{{ old('primary_color', $statusPage->primary_color) }}"
                                       pattern="^#[0-9A-Fa-f]{6}$"
                                       oninput="document.getElementById('primary_color').value = this.value"
                                       class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                            </div>
                            @error('primary_color')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Display Options --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Display Options</h3>
                    <div class="mt-6 space-y-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_public" value="1"
                                   {{ old('is_public', $statusPage->is_public) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                            <span class="ml-2 text-sm text-gray-900">Make status page public</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="show_uptime" value="1"
                                   {{ old('show_uptime', $statusPage->show_uptime) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                            <span class="ml-2 text-sm text-gray-900">Show uptime percentage</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="show_response_time" value="1"
                                   {{ old('show_response_time', $statusPage->show_response_time) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                            <span class="ml-2 text-sm text-gray-900">Show response time graph</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="allow_subscriptions" value="1"
                                   {{ old('allow_subscriptions', $statusPage->allow_subscriptions) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                            <span class="ml-2 text-sm text-gray-900">Allow visitors to subscribe to updates</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Custom Code --}}
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Custom Code (Optional)</h3>
                    <p class="mt-1 text-sm text-gray-500">Add custom CSS or HTML to personalize your status page</p>
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6">
                        <div>
                            <label for="custom_header" class="block text-sm font-medium leading-6 text-gray-900">Custom Header HTML</label>
                            <textarea name="custom_header" id="custom_header" rows="3"
                                      class="mt-2 block w-full rounded-md border-0 py-1.5 font-mono text-sm text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:leading-6 @error('custom_header') ring-red-300 @enderror">{{ old('custom_header', $statusPage->custom_header) }}</textarea>
                            @error('custom_header')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="custom_footer" class="block text-sm font-medium leading-6 text-gray-900">Custom Footer HTML</label>
                            <textarea name="custom_footer" id="custom_footer" rows="3"
                                      class="mt-2 block w-full rounded-md border-0 py-1.5 font-mono text-sm text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:leading-6 @error('custom_footer') ring-red-300 @enderror">{{ old('custom_footer', $statusPage->custom_footer) }}</textarea>
                            @error('custom_footer')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="custom_css" class="block text-sm font-medium leading-6 text-gray-900">Custom CSS</label>
                            <textarea name="custom_css" id="custom_css" rows="4"
                                      class="mt-2 block w-full rounded-md border-0 py-1.5 font-mono text-sm text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:leading-6 @error('custom_css') ring-red-300 @enderror">{{ old('custom_css', $statusPage->custom_css) }}</textarea>
                            @error('custom_css')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form actions --}}
        <div class="mt-6 flex items-center justify-end gap-x-4">
            <a href="{{ route('status-pages.show', $statusPage) }}" class="text-sm font-semibold leading-6 text-gray-900">Cancel</a>
            <button type="submit" class="rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                Update Status Page
            </button>
        </div>
    </form>
</x-app-layout>
