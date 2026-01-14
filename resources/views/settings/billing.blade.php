<x-app-layout>
    <x-slot name="title">Billing & Plans</x-slot>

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
            <a href="{{ route('settings.billing') }}" class="border-primary-500 text-primary-600 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                Billing
            </a>
            <a href="{{ route('settings.api-tokens') }}" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                API Tokens
            </a>
        </nav>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-md bg-green-50 p-4">
            <div class="flex">
                <div class="shrink-0">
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
                <div class="shrink-0">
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

    <div class="space-y-8">
        {{-- Current Plan --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="sm:flex sm:items-start sm:justify-between">
                    <div>
                        <h3 class="text-base font-semibold leading-6 text-gray-900">Current Plan</h3>
                        <div class="mt-3 flex items-center gap-4">
                            <span class="inline-flex items-center rounded-md bg-primary-100 px-3 py-1.5 text-lg font-semibold text-primary-700">
                                {{ $currentPlan->name }}
                            </span>
                            @if($organization->isOnTrial())
                                <span class="inline-flex items-center rounded-md bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-800">
                                    Trial ends {{ $organization->trial_ends_at->diffForHumans() }}
                                </span>
                            @endif
                        </div>
                        <p class="mt-3 text-sm text-gray-500">
                            @if($currentPlan->price_monthly > 0)
                                <span class="text-2xl font-bold text-gray-900">${{ number_format($currentPlan->price_monthly, 0) }}</span>
                                <span class="text-gray-500">/month</span>
                                <span class="text-gray-400 ml-2">or ${{ number_format($currentPlan->price_yearly, 0) }}/year</span>
                            @else
                                <span class="text-2xl font-bold text-gray-900">Free</span>
                            @endif
                        </p>
                    </div>
                </div>

                {{-- Plan Usage --}}
                <div class="mt-6 border-t border-gray-100 pt-6">
                    <h4 class="text-sm font-medium text-gray-900 mb-4">Current Usage</h4>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <dt class="text-sm font-medium text-gray-500">Monitors</dt>
                            <dd class="mt-1 flex items-baseline justify-between">
                                <span class="text-2xl font-semibold text-gray-900">{{ $organization->monitors()->count() }}</span>
                                <span class="text-sm text-gray-500">/ {{ $currentPlan->monitors_limit == -1 ? 'Unlimited' : $currentPlan->monitors_limit }}</span>
                            </dd>
                            @if($currentPlan->monitors_limit != -1)
                                <div class="mt-2 w-full bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-primary-600 h-1.5 rounded-full" style="width: {{ min(100, ($organization->monitors()->count() / $currentPlan->monitors_limit) * 100) }}%"></div>
                                </div>
                            @endif
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <dt class="text-sm font-medium text-gray-500">Team Members</dt>
                            <dd class="mt-1 flex items-baseline justify-between">
                                <span class="text-2xl font-semibold text-gray-900">{{ $organization->users()->count() }}</span>
                                <span class="text-sm text-gray-500">/ {{ $currentPlan->team_members_limit == -1 ? 'Unlimited' : $currentPlan->team_members_limit }}</span>
                            </dd>
                            @if($currentPlan->team_members_limit != -1)
                                <div class="mt-2 w-full bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-primary-600 h-1.5 rounded-full" style="width: {{ min(100, ($organization->users()->count() / $currentPlan->team_members_limit) * 100) }}%"></div>
                                </div>
                            @endif
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <dt class="text-sm font-medium text-gray-500">Status Pages</dt>
                            <dd class="mt-1 flex items-baseline justify-between">
                                <span class="text-2xl font-semibold text-gray-900">{{ $organization->statusPages()->count() }}</span>
                                <span class="text-sm text-gray-500">/ {{ $currentPlan->status_pages_limit == -1 ? 'Unlimited' : $currentPlan->status_pages_limit }}</span>
                            </dd>
                            @if($currentPlan->status_pages_limit != -1)
                                <div class="mt-2 w-full bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-primary-600 h-1.5 rounded-full" style="width: {{ min(100, ($organization->statusPages()->count() / $currentPlan->status_pages_limit) * 100) }}%"></div>
                                </div>
                            @endif
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <dt class="text-sm font-medium text-gray-500">Check Interval</dt>
                            <dd class="mt-1">
                                <span class="text-2xl font-semibold text-gray-900">
                                    @if($currentPlan->check_interval_seconds >= 60)
                                        {{ $currentPlan->check_interval_seconds / 60 }} min
                                    @else
                                        {{ $currentPlan->check_interval_seconds }} sec
                                    @endif
                                </span>
                            </dd>
                        </div>
                    </div>
                </div>

                {{-- Plan Features --}}
                <div class="mt-6 border-t border-gray-100 pt-6">
                    <h4 class="text-sm font-medium text-gray-900 mb-4">Plan Features</h4>
                    <ul class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <li class="flex items-center gap-2">
                            <svg class="h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-sm text-gray-600">{{ $currentPlan->monitors_limit == -1 ? 'Unlimited' : $currentPlan->monitors_limit }} monitors</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-sm text-gray-600">{{ $currentPlan->retention_days }} days data retention</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-sm text-gray-600">{{ $currentPlan->team_members_limit == -1 ? 'Unlimited' : $currentPlan->team_members_limit }} team members</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-sm text-gray-600">{{ $currentPlan->status_pages_limit == -1 ? 'Unlimited' : $currentPlan->status_pages_limit }} status pages</span>
                        </li>
                        @if($currentPlan->features)
                            @foreach($currentPlan->features as $feature)
                                <li class="flex items-center gap-2">
                                    <svg class="h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-600">{{ $feature }}</span>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>
            </div>
        </div>

        {{-- Available Plans --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Change Plan</h3>
                <p class="mt-1 text-sm text-gray-500">Upgrade or downgrade your subscription plan.</p>

                <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($plans as $plan)
                        <div class="relative rounded-lg border {{ $plan->id === $currentPlan->id ? 'border-primary-500 ring-2 ring-primary-500' : 'border-gray-200' }} bg-white p-6 shadow-sm">
                            @if($plan->id === $currentPlan->id)
                                <div class="absolute -top-3 left-4">
                                    <span class="inline-flex items-center rounded-full bg-primary-100 px-3 py-0.5 text-xs font-medium text-primary-800">
                                        Current Plan
                                    </span>
                                </div>
                            @endif

                            <div class="flex items-center justify-between">
                                <h4 class="text-lg font-semibold text-gray-900">{{ $plan->name }}</h4>
                            </div>

                            <p class="mt-4">
                                @if($plan->price_monthly > 0)
                                    <span class="text-3xl font-bold text-gray-900">${{ number_format($plan->price_monthly, 0) }}</span>
                                    <span class="text-gray-500">/mo</span>
                                @else
                                    <span class="text-3xl font-bold text-gray-900">Free</span>
                                @endif
                            </p>

                            <ul class="mt-6 space-y-3">
                                <li class="flex items-center gap-2 text-sm text-gray-600">
                                    <svg class="h-4 w-4 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                    </svg>
                                    {{ $plan->monitors_limit == -1 ? 'Unlimited' : $plan->monitors_limit }} monitors
                                </li>
                                <li class="flex items-center gap-2 text-sm text-gray-600">
                                    <svg class="h-4 w-4 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                    </svg>
                                    @if($plan->check_interval_seconds >= 60)
                                        {{ $plan->check_interval_seconds / 60 }}-minute intervals
                                    @else
                                        {{ $plan->check_interval_seconds }}-second intervals
                                    @endif
                                </li>
                                <li class="flex items-center gap-2 text-sm text-gray-600">
                                    <svg class="h-4 w-4 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                    </svg>
                                    {{ $plan->team_members_limit == -1 ? 'Unlimited' : $plan->team_members_limit }} team members
                                </li>
                                <li class="flex items-center gap-2 text-sm text-gray-600">
                                    <svg class="h-4 w-4 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                    </svg>
                                    {{ $plan->retention_days }} days retention
                                </li>
                            </ul>

                            <div class="mt-6">
                                @if($plan->id === $currentPlan->id)
                                    <button type="button" disabled class="w-full rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-400 cursor-not-allowed">
                                        Current Plan
                                    </button>
                                @else
                                    <form method="POST" action="{{ route('settings.billing.change-plan') }}" onsubmit="return confirm('Are you sure you want to change to the {{ $plan->name }} plan?')">
                                        @csrf
                                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                        <button type="submit" class="w-full rounded-md {{ $plan->price_monthly > $currentPlan->price_monthly ? 'bg-primary-600 hover:bg-primary-500 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-900' }} px-3 py-2 text-sm font-semibold shadow-sm">
                                            @if($plan->price_monthly > $currentPlan->price_monthly)
                                                Upgrade
                                            @elseif($plan->price_monthly < $currentPlan->price_monthly)
                                                Downgrade
                                            @else
                                                Switch Plan
                                            @endif
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Billing Information --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Billing Information</h3>
                <p class="mt-1 text-sm text-gray-500">Manage your payment methods and billing details.</p>

                <div class="mt-6">
                    <div class="rounded-md bg-gray-50 p-4">
                        <div class="flex">
                            <div class="shrink-0">
                                <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h4 class="text-sm font-medium text-gray-900">Payment Processing</h4>
                                <p class="mt-1 text-sm text-gray-500">
                                    Payment processing will be available soon. Currently, all plan changes are instant and billing will be calculated at the end of your billing cycle.
                                </p>
                            </div>
                        </div>
                    </div>

                    @if($organization->billing_email)
                        <div class="mt-4">
                            <dt class="text-sm font-medium text-gray-500">Billing Email</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $organization->billing_email }}</dd>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Invoices --}}
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Invoice History</h3>
                <p class="mt-1 text-sm text-gray-500">View and download your past invoices.</p>

                <div class="mt-6">
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="mt-4 text-sm text-gray-500">No invoices yet</p>
                        <p class="mt-1 text-xs text-gray-400">Your invoices will appear here after your first payment.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
