<x-app-layout>
    <x-slot name="title">Status Pages</x-slot>

    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-bold text-gray-900">Status Pages</h1>
            <p class="mt-1 text-sm text-gray-500">Create public status pages for your customers</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <a href="{{ route('status-pages.create') }}" class="block rounded-md bg-primary-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                Create Status Page
            </a>
        </div>
    </div>

    @if($statusPages->count() > 0)
        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($statusPages as $page)
                <div class="relative rounded-lg border border-gray-200 bg-white p-5 shadow-sm hover:border-gray-300">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            @if($page->logo_url)
                                <img src="{{ $page->logo_url }}" alt="{{ $page->name }}" class="h-10 w-10 rounded object-contain">
                            @else
                                <div class="flex h-10 w-10 items-center justify-center rounded" style="background-color: {{ $page->primary_color }}20">
                                    <svg class="h-6 w-6" style="color: {{ $page->primary_color }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                                    </svg>
                                </div>
                            @endif
                            <div>
                                <a href="{{ route('status-pages.show', $page) }}" class="font-medium text-gray-900 hover:text-primary-600">
                                    {{ $page->name }}
                                </a>
                                <p class="mt-0.5 text-xs text-gray-500">/status/{{ $page->slug }}</p>
                            </div>
                        </div>
                        @if(!$page->is_public)
                            <span class="inline-flex items-center rounded bg-gray-100 px-1.5 py-0.5 text-xs font-medium text-gray-600">Private</span>
                        @endif
                    </div>
                    <div class="mt-4 flex items-center gap-4 text-xs text-gray-500">
                        <span>{{ $page->components_count }} components</span>
                        <span>{{ $page->subscribers_count }} subscribers</span>
                    </div>
                    <div class="mt-4 flex items-center gap-3 border-t border-gray-100 pt-4">
                        <a href="{{ route('status.public', $page->slug) }}" target="_blank" class="text-sm text-primary-600 hover:text-primary-500">
                            View page
                        </a>
                        <span class="text-gray-300">|</span>
                        <a href="{{ route('status-pages.edit', $page) }}" class="text-sm text-gray-500 hover:text-gray-700">
                            Edit
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $statusPages->links() }}
        </div>
    @else
        <div class="mt-6 text-center rounded-lg border-2 border-dashed border-gray-300 p-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
            </svg>
            <h3 class="mt-2 text-sm font-semibold text-gray-900">No status pages</h3>
            <p class="mt-1 text-sm text-gray-500">Create a public status page to keep your customers informed.</p>
            <div class="mt-6">
                <a href="{{ route('status-pages.create') }}" class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                    <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                    </svg>
                    Create Status Page
                </a>
            </div>
        </div>
    @endif
</x-app-layout>
