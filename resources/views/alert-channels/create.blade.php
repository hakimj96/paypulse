<x-app-layout>
    <x-slot name="title">Add Alert Channel</x-slot>

    <div class="mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('alert-channels.index') }}" class="text-gray-400 hover:text-gray-500">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Add Alert Channel</h1>
                <p class="mt-1 text-sm text-gray-500">Configure a new notification channel</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('alert-channels.store') }}" x-data="{ type: 'email' }">
        @csrf

        <div class="space-y-8">
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Channel Configuration</h3>
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Channel Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                   placeholder="e.g., DevOps Team Email"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-3">
                            <label for="type" class="block text-sm font-medium leading-6 text-gray-900">Channel Type</label>
                            <select name="type" id="type" x-model="type"
                                    class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                <option value="email">Email</option>
                                <option value="slack">Slack</option>
                                <option value="telegram">Telegram</option>
                                <option value="webhook">Webhook</option>
                            </select>
                        </div>

                        {{-- Email config --}}
                        <div x-show="type === 'email'" x-cloak class="sm:col-span-6">
                            <label for="config_email" class="block text-sm font-medium leading-6 text-gray-900">Email Address</label>
                            <input type="email" name="config[email]" id="config_email"
                                   placeholder="alerts@company.com"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>

                        {{-- Slack config --}}
                        <div x-show="type === 'slack'" x-cloak class="sm:col-span-6">
                            <label for="config_webhook_url" class="block text-sm font-medium leading-6 text-gray-900">Slack Webhook URL</label>
                            <input type="url" name="config[webhook_url]" id="config_webhook_url"
                                   placeholder="https://hooks.slack.com/services/..."
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                            <p class="mt-2 text-sm text-gray-500">Create an incoming webhook in your Slack workspace settings.</p>
                        </div>

                        {{-- Telegram config --}}
                        <div x-show="type === 'telegram'" x-cloak class="sm:col-span-3">
                            <label for="config_bot_token" class="block text-sm font-medium leading-6 text-gray-900">Bot Token</label>
                            <input type="text" name="config[bot_token]" id="config_bot_token"
                                   placeholder="123456:ABC-DEF..."
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>
                        <div x-show="type === 'telegram'" x-cloak class="sm:col-span-3">
                            <label for="config_chat_id" class="block text-sm font-medium leading-6 text-gray-900">Chat ID</label>
                            <input type="text" name="config[chat_id]" id="config_chat_id"
                                   placeholder="-1001234567890"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>

                        {{-- Webhook config --}}
                        <div x-show="type === 'webhook'" x-cloak class="sm:col-span-6">
                            <label for="config_url" class="block text-sm font-medium leading-6 text-gray-900">Webhook URL</label>
                            <input type="url" name="config[url]" id="config_url"
                                   placeholder="https://api.example.com/webhooks/alerts"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                            <p class="mt-2 text-sm text-gray-500">We'll send a POST request with alert details as JSON.</p>
                        </div>

                        <div class="sm:col-span-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_enabled" value="1" checked
                                       class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                <span class="ml-2 text-sm text-gray-900">Enable this channel</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-4">
            <a href="{{ route('alert-channels.index') }}" class="text-sm font-semibold leading-6 text-gray-900">Cancel</a>
            <button type="submit" class="rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                Create Channel
            </button>
        </div>
    </form>
</x-app-layout>
