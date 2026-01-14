<x-app-layout>
    <x-slot name="title">Alert Channels</x-slot>

    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-bold text-gray-900">Alert Channels</h1>
            <p class="mt-1 text-sm text-gray-500">Configure how you receive incident notifications</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <a href="{{ route('alert-channels.create') }}" class="block rounded-md bg-primary-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                Add Channel
            </a>
        </div>
    </div>

    @if($alertChannels->count() > 0)
        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($alertChannels as $channel)
                <div class="relative flex items-start gap-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm hover:border-gray-300">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg
                        {{ $channel->type === 'email' ? 'bg-blue-100' : '' }}
                        {{ $channel->type === 'slack' ? 'bg-purple-100' : '' }}
                        {{ $channel->type === 'telegram' ? 'bg-sky-100' : '' }}
                        {{ $channel->type === 'webhook' ? 'bg-orange-100' : '' }}
                        {{ $channel->type === 'sms' ? 'bg-green-100' : '' }}">
                        @if($channel->type === 'email')
                            <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                        @elseif($channel->type === 'slack')
                            <svg class="h-6 w-6 text-purple-600" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M5.042 15.165a2.528 2.528 0 0 1-2.52 2.523A2.528 2.528 0 0 1 0 15.165a2.527 2.527 0 0 1 2.522-2.52h2.52v2.52zM6.313 15.165a2.527 2.527 0 0 1 2.521-2.52 2.527 2.527 0 0 1 2.521 2.52v6.313A2.528 2.528 0 0 1 8.834 24a2.528 2.528 0 0 1-2.521-2.522v-6.313zM8.834 5.042a2.528 2.528 0 0 1-2.521-2.52A2.528 2.528 0 0 1 8.834 0a2.528 2.528 0 0 1 2.521 2.522v2.52H8.834zM8.834 6.313a2.528 2.528 0 0 1 2.521 2.521 2.528 2.528 0 0 1-2.521 2.521H2.522A2.528 2.528 0 0 1 0 8.834a2.528 2.528 0 0 1 2.522-2.521h6.312zM18.956 8.834a2.528 2.528 0 0 1 2.522-2.521A2.528 2.528 0 0 1 24 8.834a2.528 2.528 0 0 1-2.522 2.521h-2.522V8.834zM17.688 8.834a2.528 2.528 0 0 1-2.523 2.521 2.527 2.527 0 0 1-2.52-2.521V2.522A2.527 2.527 0 0 1 15.165 0a2.528 2.528 0 0 1 2.523 2.522v6.312zM15.165 18.956a2.528 2.528 0 0 1 2.523 2.522A2.528 2.528 0 0 1 15.165 24a2.527 2.527 0 0 1-2.52-2.522v-2.522h2.52zM15.165 17.688a2.527 2.527 0 0 1-2.52-2.523 2.526 2.526 0 0 1 2.52-2.52h6.313A2.527 2.527 0 0 1 24 15.165a2.528 2.528 0 0 1-2.522 2.523h-6.313z"/>
                            </svg>
                        @elseif($channel->type === 'telegram')
                            <svg class="h-6 w-6 text-sky-600" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M11.944 0A12 12 0 1 0 24 12 12.013 12.013 0 0 0 11.944 0Zm6.04 8.04-1.64 7.73c-.12.54-.44.67-.89.42l-2.46-1.82-1.19 1.14a.62.62 0 0 1-.49.24l.18-2.52 4.56-4.12c.2-.18-.04-.28-.31-.1l-5.64 3.55-2.43-.76c-.53-.17-.54-.53.11-.78l9.51-3.67c.44-.16.83.11.69.79Z"/>
                            </svg>
                        @elseif($channel->type === 'webhook')
                            <svg class="h-6 w-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                            </svg>
                        @else
                            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                            </svg>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('alert-channels.show', $channel) }}" class="text-sm font-medium text-gray-900 hover:text-primary-600">
                                {{ $channel->name }}
                            </a>
                            @if(!$channel->is_enabled)
                                <span class="inline-flex items-center rounded bg-gray-100 px-1.5 py-0.5 text-xs font-medium text-gray-600">Disabled</span>
                            @endif
                        </div>
                        <p class="mt-1 text-sm text-gray-500">{{ ucfirst($channel->type) }}</p>
                        <div class="mt-2 flex items-center gap-2">
                            <form method="POST" action="{{ route('alert-channels.test', $channel) }}">
                                @csrf
                                <button type="submit" class="text-xs text-primary-600 hover:text-primary-500">Test</button>
                            </form>
                            <span class="text-gray-300">|</span>
                            <a href="{{ route('alert-channels.edit', $channel) }}" class="text-xs text-gray-500 hover:text-gray-700">Edit</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $alertChannels->links() }}
        </div>
    @else
        <div class="mt-6 text-center rounded-lg border-2 border-dashed border-gray-300 p-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
            </svg>
            <h3 class="mt-2 text-sm font-semibold text-gray-900">No alert channels</h3>
            <p class="mt-1 text-sm text-gray-500">Get notified when incidents occur by setting up alert channels.</p>
            <div class="mt-6">
                <a href="{{ route('alert-channels.create') }}" class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                    <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                    </svg>
                    Add Channel
                </a>
            </div>
        </div>
    @endif
</x-app-layout>
