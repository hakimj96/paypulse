<x-app-layout>
    <x-slot name="title">API Tokens</x-slot>

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Settings</h1>
        <p class="mt-1 text-sm text-gray-500">Manage your account and organization settings</p>
    </div>

    {{-- Settings navigation --}}
    <div class="border-b border-gray-200 mb-8">
        <nav class="-mb-px flex space-x-8">
            <a href="{{ route('settings.profile') }}" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                Profile
            </a>
            <a href="{{ route('settings.organization') }}" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                Organization
            </a>
            <a href="{{ route('settings.billing') }}" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                Billing
            </a>
            <a href="{{ route('settings.api-tokens') }}" class="border-primary-500 text-primary-600 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                API Tokens
            </a>
        </nav>
    </div>

    {{-- New token display --}}
    @if(session('token'))
        <div class="mb-8 rounded-md bg-green-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3 flex-1">
                    <h3 class="text-sm font-medium text-green-800">API Token Created</h3>
                    <p class="mt-2 text-sm text-green-700">
                        Please copy your API token now. You won't be able to see it again!
                    </p>
                    <div class="mt-4">
                        <code class="block rounded bg-green-100 px-3 py-2 font-mono text-sm text-green-900 break-all">{{ session('token') }}</code>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="space-y-8">
        {{-- Create Token --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Create API Token</h3>
                <p class="mt-1 text-sm text-gray-500">API tokens allow external applications to access the PayPulse API on your behalf.</p>

                <form method="POST" action="{{ route('settings.api-tokens.store') }}" class="mt-6">
                    @csrf

                    <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                        <div class="sm:col-span-4">
                            <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Token Name</label>
                            <input type="text" name="name" id="name" required
                                   placeholder="e.g., CI/CD Pipeline"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>

                        <div class="sm:col-span-4">
                            <label for="expires_at" class="block text-sm font-medium leading-6 text-gray-900">Expiration (optional)</label>
                            <input type="date" name="expires_at" id="expires_at"
                                   min="{{ now()->addDay()->format('Y-m-d') }}"
                                   class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                            <p class="mt-2 text-sm text-gray-500">Leave empty for a token that never expires.</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit" class="rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                            Create Token
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Existing Tokens --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Existing Tokens</h3>

                @if($tokens->count() > 0)
                    <ul role="list" class="mt-4 divide-y divide-gray-100">
                        @foreach($tokens as $token)
                            <li class="flex items-center justify-between gap-x-6 py-4">
                                <div class="min-w-0">
                                    <div class="flex items-start gap-x-3">
                                        <p class="text-sm font-semibold leading-6 text-gray-900">{{ $token->name }}</p>
                                        @if($token->expires_at && $token->expires_at->isPast())
                                            <span class="inline-flex items-center rounded-md bg-red-100 px-2 py-1 text-xs font-medium text-red-700">Expired</span>
                                        @elseif($token->expires_at && $token->expires_at->isBefore(now()->addDays(7)))
                                            <span class="inline-flex items-center rounded-md bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-700">Expires soon</span>
                                        @endif
                                    </div>
                                    <div class="mt-1 flex items-center gap-x-2 text-xs leading-5 text-gray-500">
                                        <p>Created {{ $token->created_at->diffForHumans() }}</p>
                                        @if($token->last_used_at)
                                            <span class="text-gray-400">&middot;</span>
                                            <p>Last used {{ $token->last_used_at->diffForHumans() }}</p>
                                        @endif
                                        @if($token->expires_at)
                                            <span class="text-gray-400">&middot;</span>
                                            <p>Expires {{ $token->expires_at->format('M d, Y') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('settings.api-tokens.destroy', $token) }}" onsubmit="return confirm('Are you sure you want to delete this token?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-red-600 shadow-sm ring-1 ring-inset ring-red-300 hover:bg-red-50">
                                        Revoke
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-4 text-sm text-gray-500">You haven't created any API tokens yet.</p>
                @endif
            </div>
        </div>

        {{-- API Documentation --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Using the API</h3>
                <div class="mt-4 prose prose-sm text-gray-500">
                    <p>Include your API token in the <code>Authorization</code> header:</p>
                    <pre class="mt-2 rounded bg-gray-50 p-3 text-sm"><code>Authorization: Bearer YOUR_API_TOKEN</code></pre>
                    <p class="mt-4">Base URL: <code>{{ url('/api') }}</code></p>
                    <p class="mt-2">Available endpoints:</p>
                    <ul class="mt-2 space-y-1">
                        <li><code>GET /api/monitors</code> - List all monitors</li>
                        <li><code>POST /api/monitors</code> - Create a monitor</li>
                        <li><code>GET /api/monitors/{id}</code> - Get monitor details</li>
                        <li><code>PUT /api/monitors/{id}</code> - Update a monitor</li>
                        <li><code>DELETE /api/monitors/{id}</code> - Delete a monitor</li>
                        <li><code>GET /api/incidents</code> - List all incidents</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
