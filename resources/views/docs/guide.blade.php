<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">User Guide</h2>
                <p class="mt-1 text-sm text-gray-500">Learn how to use PayPulse effectively</p>
            </div>
            <a href="{{ route('docs.api') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                View API Docs &rarr;
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex gap-8">
                {{-- Sidebar Navigation --}}
                <div class="hidden lg:block w-64 shrink-0">
                    <div class="sticky top-24">
                        <nav class="space-y-1">
                            <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Getting Started</p>
                            <a href="#quick-start" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Quick Start
                            </a>
                            <a href="#dashboard" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Dashboard
                            </a>

                            <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-6 mb-3">Features</p>
                            <a href="#monitors" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Monitors
                            </a>
                            <a href="#incidents" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Incidents
                            </a>
                            <a href="#alerts" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Alerts
                            </a>
                            <a href="#status-pages" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Status Pages
                            </a>
                            <a href="#reports" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Reports
                            </a>

                            <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-6 mb-3">Tips</p>
                            <a href="#keyboard" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Keyboard Shortcuts
                            </a>
                        </nav>
                    </div>
                </div>

                {{-- Main Content --}}
                <div class="flex-1 min-w-0">
                    {{-- Welcome Card --}}
                    <div class="bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 rounded-2xl p-8 mb-8 text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
                        <div class="relative">
                            <h3 class="text-2xl font-bold mb-2">Welcome to PayPulse</h3>
                            <p class="text-primary-100 text-lg max-w-2xl">Monitor your websites, APIs, and services with real-time uptime monitoring. Get instant alerts when things go wrong.</p>
                            <div class="mt-6 flex flex-wrap gap-3">
                                <a href="{{ route('monitors.create') }}" class="inline-flex items-center px-4 py-2 bg-white text-primary-700 rounded-lg font-medium text-sm hover:bg-primary-50 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Create First Monitor
                                </a>
                                <a href="{{ route('alert-channels.create') }}" class="inline-flex items-center px-4 py-2 bg-white/10 text-white rounded-lg font-medium text-sm hover:bg-white/20 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                    Set Up Alerts
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Quick Start --}}
                    <section id="quick-start" class="scroll-mt-24 mb-12">
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    Quick Start Guide
                                </h3>
                            </div>
                            <div class="p-6">
                                <p class="text-gray-600 mb-6">Get up and running in just a few minutes with these simple steps:</p>

                                <div class="space-y-4">
                                    <div class="flex gap-4">
                                        <div class="flex-shrink-0 w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                            <span class="text-primary-700 font-bold text-sm">1</span>
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-900">Create a Monitor</h4>
                                            <p class="text-sm text-gray-600 mt-1">Add your first website or API endpoint to start monitoring its uptime and performance.</p>
                                        </div>
                                    </div>

                                    <div class="flex gap-4">
                                        <div class="flex-shrink-0 w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                            <span class="text-primary-700 font-bold text-sm">2</span>
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-900">Configure Alert Channels</h4>
                                            <p class="text-sm text-gray-600 mt-1">Set up how you want to receive notifications - Email, Slack, Telegram, or webhooks.</p>
                                        </div>
                                    </div>

                                    <div class="flex gap-4">
                                        <div class="flex-shrink-0 w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                            <span class="text-primary-700 font-bold text-sm">3</span>
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-900">Create Alert Policies</h4>
                                            <p class="text-sm text-gray-600 mt-1">Define when alerts should be triggered and which channels should be notified.</p>
                                        </div>
                                    </div>

                                    <div class="flex gap-4">
                                        <div class="flex-shrink-0 w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-900">You're All Set!</h4>
                                            <p class="text-sm text-gray-600 mt-1">PayPulse will now monitor your services and alert you when issues are detected.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Dashboard --}}
                    <section id="dashboard" class="scroll-mt-24 mb-12">
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                                    </svg>
                                    Dashboard Overview
                                </h3>
                            </div>
                            <div class="p-6">
                                <p class="text-gray-600 mb-6">The dashboard provides a real-time overview of all your monitors and their current status.</p>

                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                                    <div class="p-4 bg-green-50 rounded-xl text-center">
                                        <div class="w-3 h-3 bg-green-500 rounded-full mx-auto mb-2"></div>
                                        <p class="text-sm font-semibold text-gray-900">Up</p>
                                        <p class="text-xs text-gray-500">Service operational</p>
                                    </div>
                                    <div class="p-4 bg-red-50 rounded-xl text-center">
                                        <div class="w-3 h-3 bg-red-500 rounded-full mx-auto mb-2"></div>
                                        <p class="text-sm font-semibold text-gray-900">Down</p>
                                        <p class="text-xs text-gray-500">Not responding</p>
                                    </div>
                                    <div class="p-4 bg-yellow-50 rounded-xl text-center">
                                        <div class="w-3 h-3 bg-yellow-500 rounded-full mx-auto mb-2"></div>
                                        <p class="text-sm font-semibold text-gray-900">Degraded</p>
                                        <p class="text-xs text-gray-500">Slow response</p>
                                    </div>
                                    <div class="p-4 bg-gray-100 rounded-xl text-center">
                                        <div class="w-3 h-3 bg-gray-400 rounded-full mx-auto mb-2"></div>
                                        <p class="text-sm font-semibold text-gray-900">Paused</p>
                                        <p class="text-xs text-gray-500">Monitoring paused</p>
                                    </div>
                                </div>

                                <div class="p-4 bg-blue-50 border border-blue-100 rounded-xl">
                                    <div class="flex gap-3">
                                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <div>
                                            <p class="text-sm font-medium text-blue-800">Pro Tip</p>
                                            <p class="text-sm text-blue-700 mt-1">Use the keyboard shortcut <kbd class="px-1.5 py-0.5 bg-blue-100 rounded text-xs font-mono">Cmd/Ctrl + K</kbd> to quickly search across monitors, incidents, and status pages.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Monitors --}}
                    <section id="monitors" class="scroll-mt-24 mb-12">
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    Managing Monitors
                                </h3>
                            </div>
                            <div class="p-6">
                                <h4 class="font-semibold text-gray-900 mb-4">Monitor Types</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                                    <div class="p-4 border border-gray-200 rounded-xl">
                                        <div class="flex items-center gap-3 mb-2">
                                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h5 class="font-semibold text-gray-900">HTTP(S)</h5>
                                                <p class="text-xs text-gray-500">Websites & APIs</p>
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-600">Monitor websites, REST APIs, and web services. Check response codes, content, and SSL.</p>
                                    </div>

                                    <div class="p-4 border border-gray-200 rounded-xl">
                                        <div class="flex items-center gap-3 mb-2">
                                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h5 class="font-semibold text-gray-900">TCP</h5>
                                                <p class="text-xs text-gray-500">Ports & Services</p>
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-600">Check if specific ports are open and accepting connections. Great for databases and mail servers.</p>
                                    </div>

                                    <div class="p-4 border border-gray-200 rounded-xl">
                                        <div class="flex items-center gap-3 mb-2">
                                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h5 class="font-semibold text-gray-900">Ping</h5>
                                                <p class="text-xs text-gray-500">Server Availability</p>
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-600">ICMP ping check to verify server availability and measure network latency.</p>
                                    </div>

                                    <div class="p-4 border border-gray-200 rounded-xl">
                                        <div class="flex items-center gap-3 mb-2">
                                            <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-5 h-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h5 class="font-semibold text-gray-900">DNS</h5>
                                                <p class="text-xs text-gray-500">Domain Resolution</p>
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-600">Verify DNS records are resolving correctly. Detect propagation issues early.</p>
                                    </div>

                                    <div class="p-4 border border-gray-200 rounded-xl">
                                        <div class="flex items-center gap-3 mb-2">
                                            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h5 class="font-semibold text-gray-900">SSL</h5>
                                                <p class="text-xs text-gray-500">Certificate Monitoring</p>
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-600">Get alerts before SSL certificates expire. Never face unexpected security warnings.</p>
                                    </div>
                                </div>

                                <h4 class="font-semibold text-gray-900 mb-4">Creating a Monitor</h4>
                                <ol class="space-y-3 text-sm text-gray-600">
                                    <li class="flex gap-3">
                                        <span class="flex-shrink-0 w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center text-xs font-medium">1</span>
                                        <span>Go to <strong class="text-gray-900">Monitors</strong> in the sidebar and click <strong class="text-gray-900">Add Monitor</strong></span>
                                    </li>
                                    <li class="flex gap-3">
                                        <span class="flex-shrink-0 w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center text-xs font-medium">2</span>
                                        <span>Select the monitor type (HTTP, TCP, Ping, DNS, or SSL)</span>
                                    </li>
                                    <li class="flex gap-3">
                                        <span class="flex-shrink-0 w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center text-xs font-medium">3</span>
                                        <span>Enter the URL or host to monitor</span>
                                    </li>
                                    <li class="flex gap-3">
                                        <span class="flex-shrink-0 w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center text-xs font-medium">4</span>
                                        <span>Configure check interval, timeout, and regions</span>
                                    </li>
                                    <li class="flex gap-3">
                                        <span class="flex-shrink-0 w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center text-xs font-medium">5</span>
                                        <span>Click <strong class="text-gray-900">Create Monitor</strong> to start monitoring</span>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </section>

                    {{-- Incidents --}}
                    <section id="incidents" class="scroll-mt-24 mb-12">
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    Handling Incidents
                                </h3>
                            </div>
                            <div class="p-6">
                                <p class="text-gray-600 mb-6">Incidents are automatically created when a monitor fails. Here's how to manage them effectively:</p>

                                <h4 class="font-semibold text-gray-900 mb-4">Incident States</h4>
                                <div class="flex flex-wrap gap-3 mb-6">
                                    <span class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-800 rounded-full text-sm font-medium">
                                        <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                                        Investigating
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1.5 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium">
                                        <span class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></span>
                                        Identified
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1.5 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                                        <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                                        Monitoring
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1.5 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                        Resolved
                                    </span>
                                </div>

                                <div class="grid md:grid-cols-2 gap-6">
                                    <div class="p-4 bg-gray-50 rounded-xl">
                                        <h5 class="font-semibold text-gray-900 mb-2">Acknowledge Incidents</h5>
                                        <p class="text-sm text-gray-600">Acknowledging an incident lets your team know someone is investigating. It also stops escalation alerts from being sent.</p>
                                    </div>
                                    <div class="p-4 bg-gray-50 rounded-xl">
                                        <h5 class="font-semibold text-gray-900 mb-2">Add Status Updates</h5>
                                        <p class="text-sm text-gray-600">Keep stakeholders informed by adding status updates. Public updates will appear on your status page.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Alerts --}}
                    <section id="alerts" class="scroll-mt-24 mb-12">
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                    Alert Channels & Policies
                                </h3>
                            </div>
                            <div class="p-6">
                                <h4 class="font-semibold text-gray-900 mb-4">Available Alert Channels</h4>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                                    <div class="p-4 border border-gray-200 rounded-xl text-center hover:border-primary-300 hover:bg-primary-50 transition-colors cursor-pointer">
                                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                                            <span class="text-blue-600 text-xl">@</span>
                                        </div>
                                        <p class="font-medium text-gray-900">Email</p>
                                        <p class="text-xs text-gray-500 mt-1">Multiple recipients</p>
                                    </div>
                                    <div class="p-4 border border-gray-200 rounded-xl text-center hover:border-primary-300 hover:bg-primary-50 transition-colors cursor-pointer">
                                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                                            <span class="text-purple-600 text-xl">#</span>
                                        </div>
                                        <p class="font-medium text-gray-900">Slack</p>
                                        <p class="text-xs text-gray-500 mt-1">Webhook integration</p>
                                    </div>
                                    <div class="p-4 border border-gray-200 rounded-xl text-center hover:border-primary-300 hover:bg-primary-50 transition-colors cursor-pointer">
                                        <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                                            <span class="text-cyan-600 text-xl">T</span>
                                        </div>
                                        <p class="font-medium text-gray-900">Telegram</p>
                                        <p class="text-xs text-gray-500 mt-1">Bot notifications</p>
                                    </div>
                                    <div class="p-4 border border-gray-200 rounded-xl text-center hover:border-primary-300 hover:bg-primary-50 transition-colors cursor-pointer">
                                        <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                                            <span class="text-orange-600 text-lg">&lt;/&gt;</span>
                                        </div>
                                        <p class="font-medium text-gray-900">Webhook</p>
                                        <p class="text-xs text-gray-500 mt-1">Custom endpoint</p>
                                    </div>
                                </div>

                                <div class="p-4 bg-yellow-50 border border-yellow-100 rounded-xl">
                                    <div class="flex gap-3">
                                        <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        <div>
                                            <p class="text-sm font-medium text-yellow-800">Best Practice</p>
                                            <p class="text-sm text-yellow-700 mt-1">Create separate alert policies for different severity levels. Send Slack notifications for degraded performance, but trigger PagerDuty for complete outages.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Status Pages --}}
                    <section id="status-pages" class="scroll-mt-24 mb-12">
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064" />
                                    </svg>
                                    Status Pages
                                </h3>
                            </div>
                            <div class="p-6">
                                <p class="text-gray-600 mb-6">Share your service status publicly with customers and stakeholders using beautiful status pages.</p>

                                <div class="grid md:grid-cols-2 gap-6">
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-3">Features</h4>
                                        <ul class="space-y-2 text-sm text-gray-600">
                                            <li class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Overall system status
                                            </li>
                                            <li class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Individual component status
                                            </li>
                                            <li class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                90-day uptime history
                                            </li>
                                            <li class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Incident timeline
                                            </li>
                                            <li class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Email subscriptions
                                            </li>
                                        </ul>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-3">Customization</h4>
                                        <ul class="space-y-2 text-sm text-gray-600">
                                            <li class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Custom branding & logo
                                            </li>
                                            <li class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Custom subdomain
                                            </li>
                                            <li class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Choose which monitors to show
                                            </li>
                                            <li class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Public or private access
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Reports --}}
                    <section id="reports" class="scroll-mt-24 mb-12">
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Scheduled Reports
                                </h3>
                            </div>
                            <div class="p-6">
                                <p class="text-gray-600 mb-6">Automatically receive email reports about your monitoring status on a regular schedule.</p>

                                <div class="grid md:grid-cols-3 gap-4">
                                    <div class="p-4 bg-gray-50 rounded-xl text-center">
                                        <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                                            <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <p class="font-semibold text-gray-900">Daily</p>
                                        <p class="text-xs text-gray-500 mt-1">Morning summary</p>
                                    </div>
                                    <div class="p-4 bg-gray-50 rounded-xl text-center">
                                        <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                                            <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <p class="font-semibold text-gray-900">Weekly</p>
                                        <p class="text-xs text-gray-500 mt-1">Every Monday</p>
                                    </div>
                                    <div class="p-4 bg-gray-50 rounded-xl text-center">
                                        <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                                            <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                            </svg>
                                        </div>
                                        <p class="font-semibold text-gray-900">Monthly</p>
                                        <p class="text-xs text-gray-500 mt-1">First of month</p>
                                    </div>
                                </div>

                                <div class="mt-6">
                                    <h4 class="font-semibold text-gray-900 mb-3">Report Contents</h4>
                                    <ul class="grid md:grid-cols-2 gap-2 text-sm text-gray-600">
                                        <li class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Uptime percentage for period
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Number of incidents
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Average response time
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Per-monitor breakdown
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Keyboard Shortcuts --}}
                    <section id="keyboard" class="scroll-mt-24 mb-12">
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                                    </svg>
                                    Keyboard Shortcuts
                                </h3>
                            </div>
                            <div class="p-6">
                                <p class="text-gray-600 mb-6">Navigate PayPulse faster with these keyboard shortcuts:</p>

                                <div class="grid md:grid-cols-2 gap-4">
                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                                        <span class="text-sm text-gray-700">Open global search</span>
                                        <div class="flex items-center gap-1">
                                            <kbd class="px-2 py-1 bg-white border border-gray-200 rounded text-xs font-mono shadow-sm">Cmd</kbd>
                                            <span class="text-gray-400">+</span>
                                            <kbd class="px-2 py-1 bg-white border border-gray-200 rounded text-xs font-mono shadow-sm">K</kbd>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                                        <span class="text-sm text-gray-700">Close modal / search</span>
                                        <kbd class="px-2 py-1 bg-white border border-gray-200 rounded text-xs font-mono shadow-sm">Esc</kbd>
                                    </div>
                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                                        <span class="text-sm text-gray-700">Navigate results</span>
                                        <div class="flex items-center gap-1">
                                            <kbd class="px-2 py-1 bg-white border border-gray-200 rounded text-xs font-mono shadow-sm">&uarr;</kbd>
                                            <kbd class="px-2 py-1 bg-white border border-gray-200 rounded text-xs font-mono shadow-sm">&darr;</kbd>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                                        <span class="text-sm text-gray-700">Select result</span>
                                        <kbd class="px-2 py-1 bg-white border border-gray-200 rounded text-xs font-mono shadow-sm">Enter</kbd>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Need Help --}}
                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-primary-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Need More Help?</h3>
                        <p class="text-gray-600 mb-6 max-w-md mx-auto">Can't find what you're looking for? Check out our API documentation or contact support.</p>
                        <div class="flex flex-wrap justify-center gap-3">
                            <a href="{{ route('docs.api') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition-colors shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                </svg>
                                API Documentation
                            </a>
                            <a href="mailto:support@paypulse.test" class="inline-flex items-center px-5 py-2.5 bg-primary-600 rounded-xl text-sm font-medium text-white hover:bg-primary-700 transition-colors shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                Contact Support
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
