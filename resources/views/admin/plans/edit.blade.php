<x-admin-layout>
    <x-slot name="title">Edit {{ $plan->name }}</x-slot>

    <div class="mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.plans.index') }}" class="text-gray-400 hover:text-gray-500">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Edit Plan</h1>
        </div>
    </div>

    <div class="overflow-hidden rounded-lg bg-white shadow">
        <form method="POST" action="{{ route('admin.plans.update', $plan) }}" class="px-4 py-5 sm:p-6">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Plan Name</label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" value="{{ old('name', $plan->name) }}" required
                                   class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="slug" class="block text-sm font-medium leading-6 text-gray-900">Slug</label>
                        <div class="mt-2">
                            <input type="text" name="slug" id="slug" value="{{ old('slug', $plan->slug) }}" required
                                   class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>
                        @error('slug')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium leading-6 text-gray-900">Description</label>
                    <div class="mt-2">
                        <textarea name="description" id="description" rows="3"
                                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">{{ old('description', $plan->description) }}</textarea>
                    </div>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="price" class="block text-sm font-medium leading-6 text-gray-900">Price (RM)</label>
                        <div class="mt-2">
                            <input type="number" name="price" id="price" value="{{ old('price', $plan->price_monthly) }}" min="0" step="0.01" required
                                   class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>
                        @error('price')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="billing_period" class="block text-sm font-medium leading-6 text-gray-900">Billing Period</label>
                        <div class="mt-2">
                            <select name="billing_period" id="billing_period" required
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                <option value="monthly" selected>Monthly</option>
                                <option value="yearly">Yearly</option>
                            </select>
                        </div>
                        @error('billing_period')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Plan Limits</h3>
                    <p class="mt-1 text-sm text-gray-500">Leave blank for unlimited</p>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label for="monitors_limit" class="block text-sm font-medium leading-6 text-gray-900">Monitors Limit</label>
                        <div class="mt-2">
                            <input type="number" name="monitors_limit" id="monitors_limit" value="{{ old('monitors_limit', $plan->monitors_limit) }}" min="1"
                                   class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>
                        @error('monitors_limit')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="users_limit" class="block text-sm font-medium leading-6 text-gray-900">Users Limit</label>
                        <div class="mt-2">
                            <input type="number" name="users_limit" id="users_limit" value="{{ old('users_limit', $plan->team_members_limit) }}" min="1"
                                   class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>
                        @error('users_limit')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="check_interval_minutes" class="block text-sm font-medium leading-6 text-gray-900">Check Interval (minutes)</label>
                        <div class="mt-2">
                            <input type="number" name="check_interval_minutes" id="check_interval_minutes" value="{{ old('check_interval_minutes', intval($plan->check_interval_seconds / 60)) }}" min="1" required
                                   class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>
                        @error('check_interval_minutes')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="retention_days" class="block text-sm font-medium leading-6 text-gray-900">Data Retention (days)</label>
                        <div class="mt-2">
                            <input type="number" name="retention_days" id="retention_days" value="{{ old('retention_days', $plan->retention_days) }}" min="1" required
                                   class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>
                        @error('retention_days')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status_pages_limit" class="block text-sm font-medium leading-6 text-gray-900">Status Pages Limit</label>
                        <div class="mt-2">
                            <input type="number" name="status_pages_limit" id="status_pages_limit" value="{{ old('status_pages_limit', $plan->status_pages_limit) }}" min="1"
                                   class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                        </div>
                        @error('status_pages_limit')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Features</h3>
                </div>

                @php
                    $planFeatures = $plan->features ?? [];
                @endphp

                <div class="space-y-4">
                    <div class="relative flex items-start">
                        <div class="flex h-6 items-center">
                            <input id="ssl_monitoring" name="features[]" type="checkbox" value="ssl_monitoring"
                                   {{ in_array('ssl_monitoring', old('features', $planFeatures)) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                        </div>
                        <div class="ml-3 text-sm leading-6">
                            <label for="ssl_monitoring" class="font-medium text-gray-900">SSL Monitoring</label>
                            <p class="text-gray-500">Monitor SSL certificate expiration</p>
                        </div>
                    </div>

                    <div class="relative flex items-start">
                        <div class="flex h-6 items-center">
                            <input id="api_monitoring" name="features[]" type="checkbox" value="api_monitoring"
                                   {{ in_array('api_monitoring', old('features', $planFeatures)) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                        </div>
                        <div class="ml-3 text-sm leading-6">
                            <label for="api_monitoring" class="font-medium text-gray-900">API Monitoring</label>
                            <p class="text-gray-500">Advanced API endpoint monitoring with assertions</p>
                        </div>
                    </div>

                    <div class="relative flex items-start">
                        <div class="flex h-6 items-center">
                            <input id="custom_status_page" name="features[]" type="checkbox" value="custom_status_page"
                                   {{ in_array('custom_status_page', old('features', $planFeatures)) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                        </div>
                        <div class="ml-3 text-sm leading-6">
                            <label for="custom_status_page" class="font-medium text-gray-900">Custom Status Page</label>
                            <p class="text-gray-500">Customizable public status pages</p>
                        </div>
                    </div>

                    <div class="relative flex items-start">
                        <div class="flex h-6 items-center">
                            <input id="webhooks" name="features[]" type="checkbox" value="webhooks"
                                   {{ in_array('webhooks', old('features', $planFeatures)) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                        </div>
                        <div class="ml-3 text-sm leading-6">
                            <label for="webhooks" class="font-medium text-gray-900">Webhooks</label>
                            <p class="text-gray-500">Custom webhook integrations</p>
                        </div>
                    </div>

                    <div class="relative flex items-start">
                        <div class="flex h-6 items-center">
                            <input id="slack_integration" name="features[]" type="checkbox" value="slack_integration"
                                   {{ in_array('slack_integration', old('features', $planFeatures)) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                        </div>
                        <div class="ml-3 text-sm leading-6">
                            <label for="slack_integration" class="font-medium text-gray-900">Slack Integration</label>
                            <p class="text-gray-500">Send alerts to Slack channels</p>
                        </div>
                    </div>

                    <div class="relative flex items-start">
                        <div class="flex h-6 items-center">
                            <input id="telegram_integration" name="features[]" type="checkbox" value="telegram_integration"
                                   {{ in_array('telegram_integration', old('features', $planFeatures)) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                        </div>
                        <div class="ml-3 text-sm leading-6">
                            <label for="telegram_integration" class="font-medium text-gray-900">Telegram Integration</label>
                            <p class="text-gray-500">Send alerts to Telegram</p>
                        </div>
                    </div>
                </div>

                <div class="relative flex items-start pt-6 border-t border-gray-200">
                    <div class="flex h-6 items-center">
                        <input id="is_active" name="is_active" type="checkbox" value="1"
                               {{ old('is_active', $plan->is_active) ? 'checked' : '' }}
                               class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                    </div>
                    <div class="ml-3 text-sm leading-6">
                        <label for="is_active" class="font-medium text-gray-900">Active</label>
                        <p class="text-gray-500">Make this plan available for selection</p>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-x-3">
                <a href="{{ route('admin.plans.index') }}" class="text-sm font-semibold leading-6 text-gray-900">Cancel</a>
                <button type="submit" class="rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    @if($plan->organizations_count === 0)
        {{-- Danger Zone --}}
        <div class="mt-8 overflow-hidden rounded-lg bg-white shadow border border-red-200">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-red-900">Danger Zone</h3>
                <p class="mt-2 text-sm text-gray-500">Deleting this plan is permanent and cannot be undone.</p>
                <div class="mt-4">
                    <form method="POST" action="{{ route('admin.plans.destroy', $plan) }}" onsubmit="return confirm('Are you sure you want to delete this plan? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">
                            Delete Plan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</x-admin-layout>
