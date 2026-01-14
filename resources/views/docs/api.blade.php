<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">API Documentation</h2>
                <p class="mt-1 text-sm text-gray-500">Complete reference for the PayPulse REST API</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                    API v1.0
                </span>
                <a href="{{ route('docs.guide') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                    View User Guide &rarr;
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex gap-8">
                {{-- Sidebar Navigation --}}
                <div class="hidden lg:block w-64 flex-shrink-0">
                    <div class="sticky top-24">
                        <nav class="space-y-1">
                            <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Getting Started</p>
                            <a href="#authentication" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Authentication
                            </a>
                            <a href="#rate-limiting" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Rate Limiting
                            </a>
                            <a href="#errors" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Error Handling
                            </a>

                            <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-6 mb-3">Endpoints</p>
                            <a href="#monitors" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Monitors
                            </a>
                            <a href="#incidents" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Incidents
                            </a>
                            <a href="#alert-channels" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Alert Channels
                            </a>
                            <a href="#dashboard" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Dashboard
                            </a>
                        </nav>
                    </div>
                </div>

                {{-- Main Content --}}
                <div class="flex-1 min-w-0">
                    {{-- Base URL Card --}}
                    <div class="bg-gradient-to-r from-primary-600 to-primary-700 rounded-2xl p-6 mb-8 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold mb-1">Base URL</h3>
                                <p class="text-primary-100 text-sm">All API requests should be made to:</p>
                            </div>
                            <button onclick="navigator.clipboard.writeText('{{ config('app.url') }}/api')" class="p-2 hover:bg-white/10 rounded-lg transition-colors" title="Copy to clipboard">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </button>
                        </div>
                        <code class="mt-3 block bg-white/10 backdrop-blur rounded-lg px-4 py-3 font-mono text-sm">{{ config('app.url') }}/api</code>
                    </div>

                    {{-- Authentication --}}
                    <section id="authentication" class="scroll-mt-24 mb-12">
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                    </svg>
                                    Authentication
                                </h3>
                            </div>
                            <div class="p-6">
                                <p class="text-gray-600 mb-4">
                                    PayPulse uses Bearer token authentication. Include your API token in the <code class="px-1.5 py-0.5 bg-gray-100 rounded text-sm font-mono">Authorization</code> header of all requests.
                                </p>

                                <div class="bg-gray-900 rounded-xl overflow-hidden">
                                    <div class="flex items-center justify-between px-4 py-2 bg-gray-800">
                                        <span class="text-xs text-gray-400 font-medium">Request Header</span>
                                        <button onclick="navigator.clipboard.writeText('Authorization: Bearer YOUR_API_TOKEN')" class="text-gray-400 hover:text-white transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                            </svg>
                                        </button>
                                    </div>
                                    <pre class="p-4 text-sm text-gray-300 overflow-x-auto"><code>Authorization: Bearer YOUR_API_TOKEN</code></pre>
                                </div>

                                <div class="mt-4 p-4 bg-blue-50 border border-blue-100 rounded-xl">
                                    <div class="flex gap-3">
                                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <div>
                                            <p class="text-sm font-medium text-blue-800">Getting your API Token</p>
                                            <p class="text-sm text-blue-700 mt-1">Go to <a href="{{ route('settings.api-tokens') }}" class="underline font-medium">Settings &rarr; API Tokens</a> to generate a new token.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Rate Limiting --}}
                    <section id="rate-limiting" class="scroll-mt-24 mb-12">
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Rate Limiting
                                </h3>
                            </div>
                            <div class="p-6">
                                <p class="text-gray-600 mb-6">API requests are rate limited based on operation type to ensure fair usage.</p>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="bg-gray-50 rounded-xl p-4 text-center">
                                        <div class="inline-flex items-center justify-center w-12 h-12 bg-green-100 rounded-full mb-3">
                                            <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </div>
                                        <p class="text-2xl font-bold text-gray-900">60</p>
                                        <p class="text-sm text-gray-500">requests/min</p>
                                        <p class="text-xs text-gray-400 mt-1">Read Operations (GET)</p>
                                    </div>

                                    <div class="bg-gray-50 rounded-xl p-4 text-center">
                                        <div class="inline-flex items-center justify-center w-12 h-12 bg-yellow-100 rounded-full mb-3">
                                            <svg class="w-6 h-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </div>
                                        <p class="text-2xl font-bold text-gray-900">30</p>
                                        <p class="text-sm text-gray-500">requests/min</p>
                                        <p class="text-xs text-gray-400 mt-1">Write Operations (POST/PUT)</p>
                                    </div>

                                    <div class="bg-gray-50 rounded-xl p-4 text-center">
                                        <div class="inline-flex items-center justify-center w-12 h-12 bg-purple-100 rounded-full mb-3">
                                            <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064" />
                                            </svg>
                                        </div>
                                        <p class="text-2xl font-bold text-gray-900">30</p>
                                        <p class="text-sm text-gray-500">requests/min</p>
                                        <p class="text-xs text-gray-400 mt-1">Public Endpoints</p>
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
                                    Monitors
                                </h3>
                            </div>
                            <div class="divide-y divide-gray-100">
                                {{-- List Monitors --}}
                                <div class="p-6">
                                    <div class="flex items-center gap-3 mb-4">
                                        <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md">GET</span>
                                        <code class="text-sm font-mono text-gray-700">/api/monitors</code>
                                    </div>
                                    <p class="text-sm text-gray-600 mb-4">List all monitors for your organization.</p>

                                    <div class="bg-gray-50 rounded-lg p-4">
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Query Parameters</p>
                                        <div class="space-y-2 text-sm">
                                            <div class="flex items-start gap-3">
                                                <code class="px-1.5 py-0.5 bg-gray-200 rounded text-xs font-mono flex-shrink-0">status</code>
                                                <span class="text-gray-600">Filter by status: <code class="text-xs">up</code>, <code class="text-xs">down</code>, <code class="text-xs">degraded</code>, <code class="text-xs">unknown</code></span>
                                            </div>
                                            <div class="flex items-start gap-3">
                                                <code class="px-1.5 py-0.5 bg-gray-200 rounded text-xs font-mono flex-shrink-0">type</code>
                                                <span class="text-gray-600">Filter by type: <code class="text-xs">http</code>, <code class="text-xs">tcp</code>, <code class="text-xs">ping</code>, <code class="text-xs">dns</code>, <code class="text-xs">ssl</code></span>
                                            </div>
                                            <div class="flex items-start gap-3">
                                                <code class="px-1.5 py-0.5 bg-gray-200 rounded text-xs font-mono flex-shrink-0">search</code>
                                                <span class="text-gray-600">Search by monitor name</span>
                                            </div>
                                            <div class="flex items-start gap-3">
                                                <code class="px-1.5 py-0.5 bg-gray-200 rounded text-xs font-mono flex-shrink-0">per_page</code>
                                                <span class="text-gray-600">Results per page (default: 15)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Create Monitor --}}
                                <div class="p-6">
                                    <div class="flex items-center gap-3 mb-4">
                                        <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md">POST</span>
                                        <code class="text-sm font-mono text-gray-700">/api/monitors</code>
                                    </div>
                                    <p class="text-sm text-gray-600 mb-4">Create a new monitor.</p>

                                    <div class="bg-gray-900 rounded-xl overflow-hidden">
                                        <div class="flex items-center justify-between px-4 py-2 bg-gray-800">
                                            <span class="text-xs text-gray-400 font-medium">Request Body</span>
                                        </div>
                                        <pre class="p-4 text-xs text-gray-300 overflow-x-auto"><code>{
  "name": "My Website",
  "type": "http",
  "url": "https://example.com",
  "method": "GET",
  "timeout_seconds": 30,
  "check_interval_seconds": 300,
  "regions": ["us-east", "eu-west"],
  "verify_ssl": true,
  "follow_redirects": true,
  "expected_status_codes": [200, 201],
  "headers": {
    "Accept": "application/json"
  }
}</code></pre>
                                    </div>

                                    <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
                                        <div>
                                            <p class="font-medium text-gray-700 mb-2">Required Fields</p>
                                            <ul class="space-y-1 text-gray-600">
                                                <li><code class="text-xs bg-gray-100 px-1 rounded">name</code> - Monitor name</li>
                                                <li><code class="text-xs bg-gray-100 px-1 rounded">type</code> - http, tcp, ping, dns, ssl</li>
                                                <li><code class="text-xs bg-gray-100 px-1 rounded">url</code> - Target URL or host</li>
                                            </ul>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-700 mb-2">Optional Fields</p>
                                            <ul class="space-y-1 text-gray-600">
                                                <li><code class="text-xs bg-gray-100 px-1 rounded">method</code> - HTTP method</li>
                                                <li><code class="text-xs bg-gray-100 px-1 rounded">headers</code> - Custom headers</li>
                                                <li><code class="text-xs bg-gray-100 px-1 rounded">auth_type</code> - none, basic, bearer</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                {{-- Other Monitor endpoints --}}
                                <div class="p-6 space-y-4">
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md">GET</span>
                                        <code class="text-sm font-mono text-gray-700">/api/monitors/{id}</code>
                                        <span class="text-sm text-gray-500">Get a single monitor</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-md">PUT</span>
                                        <code class="text-sm font-mono text-gray-700">/api/monitors/{id}</code>
                                        <span class="text-sm text-gray-500">Update a monitor</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-md">DELETE</span>
                                        <code class="text-sm font-mono text-gray-700">/api/monitors/{id}</code>
                                        <span class="text-sm text-gray-500">Delete a monitor</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md">POST</span>
                                        <code class="text-sm font-mono text-gray-700">/api/monitors/{id}/pause</code>
                                        <span class="text-sm text-gray-500">Pause monitoring</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md">POST</span>
                                        <code class="text-sm font-mono text-gray-700">/api/monitors/{id}/resume</code>
                                        <span class="text-sm text-gray-500">Resume monitoring</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md">GET</span>
                                        <code class="text-sm font-mono text-gray-700">/api/monitors/{id}/checks</code>
                                        <span class="text-sm text-gray-500">Get check history</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md">GET</span>
                                        <code class="text-sm font-mono text-gray-700">/api/monitors/{id}/stats</code>
                                        <span class="text-sm text-gray-500">Get statistics</span>
                                    </div>
                                </div>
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
                                    Incidents
                                </h3>
                            </div>
                            <div class="divide-y divide-gray-100">
                                <div class="p-6 space-y-4">
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md">GET</span>
                                        <code class="text-sm font-mono text-gray-700">/api/incidents</code>
                                        <span class="text-sm text-gray-500">List all incidents</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md">GET</span>
                                        <code class="text-sm font-mono text-gray-700">/api/incidents/{id}</code>
                                        <span class="text-sm text-gray-500">Get incident details</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md">POST</span>
                                        <code class="text-sm font-mono text-gray-700">/api/incidents/{id}/acknowledge</code>
                                        <span class="text-sm text-gray-500">Acknowledge incident</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md">POST</span>
                                        <code class="text-sm font-mono text-gray-700">/api/incidents/{id}/resolve</code>
                                        <span class="text-sm text-gray-500">Resolve incident</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md">POST</span>
                                        <code class="text-sm font-mono text-gray-700">/api/incidents/{id}/update</code>
                                        <span class="text-sm text-gray-500">Add status update</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md">GET</span>
                                        <code class="text-sm font-mono text-gray-700">/api/incidents/{id}/updates</code>
                                        <span class="text-sm text-gray-500">Get all updates</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Alert Channels --}}
                    <section id="alert-channels" class="scroll-mt-24 mb-12">
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                    Alert Channels
                                </h3>
                            </div>
                            <div class="divide-y divide-gray-100">
                                <div class="p-6 space-y-4">
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md">GET</span>
                                        <code class="text-sm font-mono text-gray-700">/api/alert-channels</code>
                                        <span class="text-sm text-gray-500">List all channels</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md">POST</span>
                                        <code class="text-sm font-mono text-gray-700">/api/alert-channels</code>
                                        <span class="text-sm text-gray-500">Create channel</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md">GET</span>
                                        <code class="text-sm font-mono text-gray-700">/api/alert-channels/{id}</code>
                                        <span class="text-sm text-gray-500">Get channel details</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-md">PUT</span>
                                        <code class="text-sm font-mono text-gray-700">/api/alert-channels/{id}</code>
                                        <span class="text-sm text-gray-500">Update channel</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-md">DELETE</span>
                                        <code class="text-sm font-mono text-gray-700">/api/alert-channels/{id}</code>
                                        <span class="text-sm text-gray-500">Delete channel</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md">POST</span>
                                        <code class="text-sm font-mono text-gray-700">/api/alert-channels/{id}/test</code>
                                        <span class="text-sm text-gray-500">Send test alert</span>
                                    </div>
                                </div>

                                {{-- Channel Types --}}
                                <div class="p-6">
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4">Supported Channel Types</p>
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                        <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
                                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                                <span class="text-blue-600 text-sm">@</span>
                                            </div>
                                            <span class="text-sm font-medium text-gray-700">Email</span>
                                        </div>
                                        <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
                                            <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                                <span class="text-purple-600 text-sm">#</span>
                                            </div>
                                            <span class="text-sm font-medium text-gray-700">Slack</span>
                                        </div>
                                        <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
                                            <div class="w-8 h-8 bg-cyan-100 rounded-lg flex items-center justify-center">
                                                <span class="text-cyan-600 text-sm">T</span>
                                            </div>
                                            <span class="text-sm font-medium text-gray-700">Telegram</span>
                                        </div>
                                        <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
                                            <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                                                <span class="text-orange-600 text-sm">&lt;/&gt;</span>
                                            </div>
                                            <span class="text-sm font-medium text-gray-700">Webhook</span>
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
                                    Dashboard
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md">GET</span>
                                    <code class="text-sm font-mono text-gray-700">/api/dashboard</code>
                                </div>
                                <p class="text-sm text-gray-600 mb-4">Get a summary of your organization's monitoring status.</p>

                                <div class="bg-gray-900 rounded-xl overflow-hidden">
                                    <div class="flex items-center justify-between px-4 py-2 bg-gray-800">
                                        <span class="text-xs text-gray-400 font-medium">Response</span>
                                    </div>
                                    <pre class="p-4 text-xs text-gray-300 overflow-x-auto"><code>{
  "data": {
    "monitors": {
      "total": 10,
      "up": 8,
      "down": 1,
      "degraded": 1,
      "unknown": 0,
      "paused": 0
    },
    "active_incidents": 2,
    "plan": {
      "name": "Pro",
      "monitors_limit": 50,
      "monitors_used": 10
    }
  }
}</code></pre>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Error Handling --}}
                    <section id="errors" class="scroll-mt-24 mb-12">
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Error Handling
                                </h3>
                            </div>
                            <div class="p-6">
                                <p class="text-gray-600 mb-6">The API uses standard HTTP status codes to indicate success or failure.</p>

                                <div class="space-y-3">
                                    <div class="flex items-center gap-4 p-3 bg-green-50 rounded-lg">
                                        <span class="px-2.5 py-1 bg-green-200 text-green-800 text-xs font-bold rounded">200</span>
                                        <span class="text-sm text-gray-700">Success</span>
                                    </div>
                                    <div class="flex items-center gap-4 p-3 bg-green-50 rounded-lg">
                                        <span class="px-2.5 py-1 bg-green-200 text-green-800 text-xs font-bold rounded">201</span>
                                        <span class="text-sm text-gray-700">Created</span>
                                    </div>
                                    <div class="flex items-center gap-4 p-3 bg-yellow-50 rounded-lg">
                                        <span class="px-2.5 py-1 bg-yellow-200 text-yellow-800 text-xs font-bold rounded">401</span>
                                        <span class="text-sm text-gray-700">Unauthorized - Invalid or missing token</span>
                                    </div>
                                    <div class="flex items-center gap-4 p-3 bg-yellow-50 rounded-lg">
                                        <span class="px-2.5 py-1 bg-yellow-200 text-yellow-800 text-xs font-bold rounded">403</span>
                                        <span class="text-sm text-gray-700">Forbidden - Plan limit reached</span>
                                    </div>
                                    <div class="flex items-center gap-4 p-3 bg-yellow-50 rounded-lg">
                                        <span class="px-2.5 py-1 bg-yellow-200 text-yellow-800 text-xs font-bold rounded">404</span>
                                        <span class="text-sm text-gray-700">Not Found</span>
                                    </div>
                                    <div class="flex items-center gap-4 p-3 bg-red-50 rounded-lg">
                                        <span class="px-2.5 py-1 bg-red-200 text-red-800 text-xs font-bold rounded">422</span>
                                        <span class="text-sm text-gray-700">Validation Error</span>
                                    </div>
                                    <div class="flex items-center gap-4 p-3 bg-red-50 rounded-lg">
                                        <span class="px-2.5 py-1 bg-red-200 text-red-800 text-xs font-bold rounded">429</span>
                                        <span class="text-sm text-gray-700">Rate Limit Exceeded</span>
                                    </div>
                                </div>

                                <div class="mt-6 bg-gray-900 rounded-xl overflow-hidden">
                                    <div class="flex items-center justify-between px-4 py-2 bg-gray-800">
                                        <span class="text-xs text-gray-400 font-medium">Error Response Example</span>
                                    </div>
                                    <pre class="p-4 text-xs text-gray-300 overflow-x-auto"><code>{
  "message": "The given data was invalid.",
  "errors": {
    "name": ["The name field is required."],
    "url": ["The url must be a valid URL."]
  }
}</code></pre>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Health Check --}}
                    <section class="mb-12">
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                    Public Endpoints
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md">GET</span>
                                    <code class="text-sm font-mono text-gray-700">/api/health</code>
                                    <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-xs rounded-full">No auth required</span>
                                </div>
                                <p class="text-sm text-gray-600 mb-4">Health check endpoint for monitoring API availability.</p>

                                <div class="bg-gray-900 rounded-xl overflow-hidden">
                                    <div class="flex items-center justify-between px-4 py-2 bg-gray-800">
                                        <span class="text-xs text-gray-400 font-medium">Response</span>
                                    </div>
                                    <pre class="p-4 text-xs text-gray-300 overflow-x-auto"><code>{
  "status": "ok",
  "timestamp": "2026-01-14T12:00:00+00:00"
}</code></pre>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
