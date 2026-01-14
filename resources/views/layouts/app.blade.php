<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Dashboard' }} - {{ config('app.name', 'PayPulse') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full font-sans antialiased">
    {{-- Real-time notifications container --}}
    <div x-data="realtime({{ auth()->user()->organization_id }})" x-init="init()">
        {{-- Notification toasts --}}
        <div class="fixed top-4 right-4 z-50 space-y-2" aria-live="polite">
            <template x-for="notification in notifications" :key="notification.id">
                <div x-show="true"
                     x-transition:enter="transform ease-out duration-300 transition"
                     x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
                     x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     :class="{
                         'bg-red-50 border-red-400': notification.type === 'error',
                         'bg-green-50 border-green-400': notification.type === 'success',
                         'bg-blue-50 border-blue-400': notification.type === 'info'
                     }"
                     class="max-w-sm w-full shadow-lg rounded-lg pointer-events-auto border-l-4 p-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <template x-if="notification.type === 'error'">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                                </svg>
                            </template>
                            <template x-if="notification.type === 'success'">
                                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                </svg>
                            </template>
                        </div>
                        <div class="ml-3 w-0 flex-1">
                            <p class="text-sm font-medium" :class="{
                                'text-red-800': notification.type === 'error',
                                'text-green-800': notification.type === 'success'
                            }" x-text="notification.title"></p>
                            <p class="mt-1 text-sm" :class="{
                                'text-red-700': notification.type === 'error',
                                'text-green-700': notification.type === 'success'
                            }" x-text="notification.message"></p>
                            <a x-show="notification.url" :href="notification.url" class="mt-1 text-sm font-medium underline" :class="{
                                'text-red-600 hover:text-red-500': notification.type === 'error',
                                'text-green-600 hover:text-green-500': notification.type === 'success'
                            }">View details</a>
                        </div>
                        <div class="ml-4 flex-shrink-0 flex">
                            <button @click="dismissNotification(notification.id)" class="rounded-md inline-flex text-gray-400 hover:text-gray-500">
                                <span class="sr-only">Close</span>
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <div x-data="{ sidebarOpen: false }" class="min-h-full">
        {{-- Mobile sidebar backdrop --}}
        <div x-show="sidebarOpen" x-cloak class="relative z-50 lg:hidden" role="dialog" aria-modal="true">
            <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-900/80" @click="sidebarOpen = false"></div>

            <div class="fixed inset-0 flex">
                <div x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform"
                     x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                     x-transition:leave="transition ease-in-out duration-300 transform"
                     x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
                     class="relative mr-16 flex w-full max-w-xs flex-1">
                    <div class="absolute left-full top-0 flex w-16 justify-center pt-5">
                        <button type="button" class="-m-2.5 p-2.5" @click="sidebarOpen = false">
                            <span class="sr-only">Close sidebar</span>
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    @include('layouts.partials.sidebar')
                </div>
            </div>
        </div>

        {{-- Desktop sidebar --}}
        <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-64 lg:flex-col">
            @include('layouts.partials.sidebar')
        </div>

        {{-- Main content area --}}
        <div class="lg:pl-64">
            {{-- Top navbar --}}
            <div class="sticky top-0 z-40 flex h-16 shrink-0 items-center gap-x-4 border-b border-gray-200 bg-white px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8">
                <button type="button" class="-m-2.5 p-2.5 text-gray-700 lg:hidden" @click="sidebarOpen = true">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <div class="h-6 w-px bg-gray-200 lg:hidden"></div>

                <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
                    {{-- Global Search --}}
                    <div x-data="globalSearch()" x-init="init()" class="relative flex flex-1" @keydown.escape="close()" @keydown.cmd.k.window.prevent="open = true" @keydown.ctrl.k.window.prevent="open = true">
                        <button type="button" @click="open = true" class="flex items-center gap-2 w-full text-left">
                            <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-sm text-gray-400">Search monitors, incidents...</span>
                            <kbd class="ml-auto hidden lg:inline-flex items-center gap-1 rounded border border-gray-200 bg-gray-50 px-2 py-0.5 text-xs text-gray-400">
                                <span class="text-xs">⌘</span>K
                            </kbd>
                        </button>

                        {{-- Search Modal --}}
                        <div x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto p-4 sm:p-6 md:p-20" role="dialog" aria-modal="true">
                            <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-25 transition-opacity" @click="close()"></div>

                            <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="mx-auto max-w-xl transform rounded-xl bg-white shadow-2xl ring-1 ring-black ring-opacity-5 transition-all">
                                <div class="relative">
                                    <svg class="pointer-events-none absolute left-4 top-3.5 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                                    </svg>
                                    <input x-ref="searchInput" x-model="query" @input.debounce.300ms="search()" @keydown.arrow-down.prevent="navigate('down')" @keydown.arrow-up.prevent="navigate('up')" @keydown.enter.prevent="selectResult()" type="text" class="h-12 w-full border-0 bg-transparent pl-11 pr-4 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm" placeholder="Search monitors, incidents, status pages..." role="combobox" aria-expanded="false" aria-controls="search-results">
                                    <div x-show="loading" class="absolute right-4 top-3.5">
                                        <div class="loading-spinner"></div>
                                    </div>
                                </div>

                                {{-- Results --}}
                                <div x-show="results.length > 0 || (query.length >= 2 && !loading)" class="border-t border-gray-100 py-2">
                                    <template x-if="results.length > 0">
                                        <ul id="search-results" class="max-h-72 scroll-py-2 overflow-y-auto text-sm text-gray-800">
                                            <template x-for="(result, index) in results" :key="result.id + result.type">
                                                <li>
                                                    <a :href="result.url" :class="{ 'bg-primary-50': selectedIndex === index }" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-50 cursor-pointer" @click="close()" @mouseenter="selectedIndex = index">
                                                        <span class="flex-shrink-0">
                                                            <template x-if="result.type === 'monitor'">
                                                                <span :class="{
                                                                    'bg-green-100 text-green-600': result.status === 'up',
                                                                    'bg-red-100 text-red-600': result.status === 'down',
                                                                    'bg-yellow-100 text-yellow-600': result.status === 'degraded',
                                                                    'bg-gray-100 text-gray-600': !['up', 'down', 'degraded'].includes(result.status)
                                                                }" class="inline-flex h-8 w-8 items-center justify-center rounded-full">
                                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                                                </span>
                                                            </template>
                                                            <template x-if="result.type === 'incident'">
                                                                <span :class="{
                                                                    'bg-red-100 text-red-600': result.status !== 'resolved',
                                                                    'bg-green-100 text-green-600': result.status === 'resolved'
                                                                }" class="inline-flex h-8 w-8 items-center justify-center rounded-full">
                                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                                                </span>
                                                            </template>
                                                            <template x-if="result.type === 'status_page'">
                                                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-primary-100 text-primary-600">
                                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064" /></svg>
                                                                </span>
                                                            </template>
                                                        </span>
                                                        <div class="min-w-0 flex-1">
                                                            <p class="font-medium truncate" x-text="result.title"></p>
                                                            <p class="text-xs text-gray-500 truncate" x-text="result.subtitle"></p>
                                                        </div>
                                                        <span class="flex-shrink-0 text-xs text-gray-400 capitalize" x-text="result.type.replace('_', ' ')"></span>
                                                    </a>
                                                </li>
                                            </template>
                                        </ul>
                                    </template>
                                    <template x-if="results.length === 0 && query.length >= 2 && !loading">
                                        <p class="px-4 py-8 text-center text-sm text-gray-500">No results found for "<span x-text="query"></span>"</p>
                                    </template>
                                </div>

                                {{-- Footer --}}
                                <div class="flex flex-wrap items-center bg-gray-50 px-4 py-2.5 text-xs text-gray-700 rounded-b-xl">
                                    <kbd class="mx-1 flex h-5 w-5 items-center justify-center rounded border border-gray-300 bg-white font-semibold">&uarr;</kbd>
                                    <kbd class="mx-1 flex h-5 w-5 items-center justify-center rounded border border-gray-300 bg-white font-semibold">&darr;</kbd>
                                    <span class="mr-3">to navigate</span>
                                    <kbd class="mx-1 flex h-5 items-center justify-center rounded border border-gray-300 bg-white px-1.5 font-semibold">Enter</kbd>
                                    <span class="mr-3">to select</span>
                                    <kbd class="mx-1 flex h-5 items-center justify-center rounded border border-gray-300 bg-white px-1.5 font-semibold">Esc</kbd>
                                    <span>to close</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-x-4 lg:gap-x-6">
                        {{-- Notifications --}}
                        <button type="button" class="-m-2.5 p-2.5 text-gray-400 hover:text-gray-500">
                            <span class="sr-only">View notifications</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                            </svg>
                        </button>

                        <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-gray-200"></div>

                        {{-- Profile dropdown --}}
                        <div x-data="dropdown" class="relative">
                            <button type="button" class="-m-1.5 flex items-center p-1.5" @click="toggle" id="user-menu-button">
                                <span class="sr-only">Open user menu</span>
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-primary-600">
                                    <span class="text-sm font-medium leading-none text-white">{{ substr(auth()->user()->name ?? 'U', 0, 1) }}</span>
                                </span>
                                <span class="hidden lg:flex lg:items-center">
                                    <span class="ml-4 text-sm font-semibold leading-6 text-gray-900">{{ auth()->user()->name ?? 'User' }}</span>
                                    <svg class="ml-2 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            </button>

                            <div x-show="open" x-cloak @click.away="close" x-transition
                                 class="absolute right-0 z-10 mt-2.5 w-48 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5">
                                <a href="{{ route('settings.profile') }}" class="block px-3 py-1 text-sm leading-6 text-gray-900 hover:bg-gray-50">Your profile</a>
                                <a href="{{ route('settings.organization') }}" class="block px-3 py-1 text-sm leading-6 text-gray-900 hover:bg-gray-50">Organization</a>
                                <div class="border-t border-gray-100 my-1"></div>
                                <a href="{{ route('docs.guide') }}" class="block px-3 py-1 text-sm leading-6 text-gray-900 hover:bg-gray-50">User Guide</a>
                                <a href="{{ route('docs.api') }}" class="block px-3 py-1 text-sm leading-6 text-gray-900 hover:bg-gray-50">API Docs</a>
                                <div class="border-t border-gray-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full px-3 py-1 text-left text-sm leading-6 text-gray-900 hover:bg-gray-50">Sign out</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Page content --}}
            <main class="py-6">
                <div class="px-4 sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
