<x-app-layout>
    <x-slot name="title">{{ $alertChannel->name }}</x-slot>

    <div class="mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('alert-channels.index') }}" class="text-gray-400 hover:text-gray-500">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
            </a>
            <div class="flex-1">
                <h1 class="text-2xl font-bold text-gray-900">{{ $alertChannel->name }}</h1>
                <p class="mt-1 text-sm text-gray-500">{{ ucfirst($alertChannel->type) }} Alert Channel</p>
            </div>
            <div class="flex items-center gap-3">
                <form method="POST" action="{{ route('alert-channels.test', $alertChannel) }}" class="inline">
                    @csrf
                    <button type="submit" class="rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-200">
                        Send Test
                    </button>
                </form>
                <a href="{{ route('alert-channels.edit', $alertChannel) }}" class="rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                    Edit Channel
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-md bg-green-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 rounded-md bg-red-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- Channel Details --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Channel Details</h3>
                <dl class="mt-4 divide-y divide-gray-100">
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Name</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $alertChannel->name }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Type</dt>
                        <dd class="col-span-2 text-sm text-gray-900">
                            <span class="inline-flex items-center rounded-md bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">
                                {{ ucfirst($alertChannel->type) }}
                            </span>
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="col-span-2 text-sm">
                            @if($alertChannel->is_active)
                                <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Active</span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">Disabled</span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Verified</dt>
                        <dd class="col-span-2 text-sm">
                            @if($alertChannel->is_verified)
                                <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Verified</span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-700">Not Verified</span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Last Used</dt>
                        <dd class="col-span-2 text-sm text-gray-900">
                            {{ $alertChannel->last_used_at?->diffForHumans() ?? 'Never' }}
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Failure Count</dt>
                        <dd class="col-span-2 text-sm text-gray-900">
                            @if($alertChannel->failure_count > 0)
                                <span class="text-red-600 font-medium">{{ $alertChannel->failure_count }}</span>
                            @else
                                0
                            @endif
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">Created</dt>
                        <dd class="col-span-2 text-sm text-gray-900">{{ $alertChannel->created_at->format('M d, Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Configuration --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Configuration</h3>
                <dl class="mt-4 divide-y divide-gray-100">
                    @if($alertChannel->type === 'email')
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Email</dt>
                            <dd class="col-span-2 text-sm text-gray-900">{{ $alertChannel->config['email'] ?? '-' }}</dd>
                        </div>
                    @elseif($alertChannel->type === 'slack')
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Webhook URL</dt>
                            <dd class="col-span-2 text-sm text-gray-900 truncate">
                                {{ Str::mask($alertChannel->config['webhook_url'] ?? '', '*', 40) }}
                            </dd>
                        </div>
                    @elseif($alertChannel->type === 'telegram')
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Bot Token</dt>
                            <dd class="col-span-2 text-sm text-gray-900">
                                {{ Str::mask($alertChannel->config['bot_token'] ?? '', '*', 10) }}
                            </dd>
                        </div>
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Chat ID</dt>
                            <dd class="col-span-2 text-sm text-gray-900">{{ $alertChannel->config['chat_id'] ?? '-' }}</dd>
                        </div>
                    @elseif($alertChannel->type === 'webhook')
                        <div class="py-3 grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">URL</dt>
                            <dd class="col-span-2 text-sm text-gray-900 truncate">{{ $alertChannel->config['url'] ?? '-' }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    {{-- Alert History --}}
    <div class="mt-8 bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-base font-semibold leading-6 text-gray-900">Recent Alert History</h3>
            @if($alertChannel->alertHistory && $alertChannel->alertHistory->count() > 0)
                <div class="mt-4 flow-root">
                    <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                            <table class="min-w-full divide-y divide-gray-300">
                                <thead>
                                    <tr>
                                        <th scope="col" class="py-3.5 pl-0 pr-3 text-left text-sm font-semibold text-gray-900">Time</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Type</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Message</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($alertChannel->alertHistory as $history)
                                        <tr>
                                            <td class="whitespace-nowrap py-4 pl-0 pr-3 text-sm text-gray-500">
                                                {{ $history->created_at->diffForHumans() }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-900">
                                                {{ $history->alert_type ?? '-' }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm">
                                                @if($history->success)
                                                    <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Sent</span>
                                                @else
                                                    <span class="inline-flex items-center rounded-md bg-red-100 px-2 py-1 text-xs font-medium text-red-700">Failed</span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-4 text-sm text-gray-500 truncate max-w-xs">
                                                {{ $history->error ?? 'Delivered successfully' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <p class="mt-4 text-sm text-gray-500">No alerts have been sent through this channel yet.</p>
            @endif
        </div>
    </div>
</x-app-layout>
