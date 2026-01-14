<x-app-layout>
    <x-slot name="title">Maintenance Windows</x-slot>

    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-bold text-gray-900">Maintenance Windows</h1>
            <p class="mt-1 text-sm text-gray-500">Schedule maintenance periods to prevent false alerts</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <a href="{{ route('maintenance.create') }}" class="block rounded-md bg-primary-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                Schedule Maintenance
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="mt-6 border-b border-gray-200">
        <nav class="-mb-px flex space-x-8">
            <a href="{{ route('maintenance.index', ['filter' => 'upcoming']) }}"
               class="{{ $filter === 'upcoming' ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                Upcoming
            </a>
            <a href="{{ route('maintenance.index', ['filter' => 'active']) }}"
               class="{{ $filter === 'active' ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                Active
            </a>
            <a href="{{ route('maintenance.index', ['filter' => 'past']) }}"
               class="{{ $filter === 'past' ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                Past
            </a>
        </nav>
    </div>

    @if($maintenanceWindows->count() > 0)
        <div class="mt-6 flow-root">
            <ul role="list" class="divide-y divide-gray-100">
                @foreach($maintenanceWindows as $maintenance)
                    <li class="bg-white shadow sm:rounded-lg mb-4">
                        <div class="px-4 py-5 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="h-3 w-3 rounded-full
                                        {{ now()->between($maintenance->starts_at, $maintenance->ends_at) ? 'bg-yellow-500' : '' }}
                                        {{ $maintenance->starts_at->isFuture() ? 'bg-blue-500' : '' }}
                                        {{ $maintenance->ends_at->isPast() ? 'bg-gray-400' : '' }}"></div>
                                    <a href="{{ route('maintenance.show', $maintenance) }}" class="text-sm font-medium text-primary-600 hover:text-primary-500">
                                        {{ $maintenance->name }}
                                    </a>
                                    @if($maintenance->is_recurring)
                                        <span class="inline-flex items-center rounded bg-blue-100 px-1.5 py-0.5 text-xs font-medium text-blue-700">Recurring</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('maintenance.edit', $maintenance) }}" class="text-sm text-gray-500 hover:text-gray-700">Edit</a>
                                    <span class="text-gray-300">|</span>
                                    <form method="POST" action="{{ route('maintenance.destroy', $maintenance) }}" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-red-600 hover:text-red-500">Delete</button>
                                    </form>
                                </div>
                            </div>
                            <div class="mt-2 sm:flex sm:justify-between">
                                <div class="sm:flex">
                                    <p class="flex items-center text-sm text-gray-500">
                                        <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5.75 2a.75.75 0 01.75.75V4h7V2.75a.75.75 0 011.5 0V4h.25A2.75 2.75 0 0118 6.75v8.5A2.75 2.75 0 0115.25 18H4.75A2.75 2.75 0 012 15.25v-8.5A2.75 2.75 0 014.75 4H5V2.75A.75.75 0 015.75 2zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75z" clip-rule="evenodd" />
                                        </svg>
                                        {{ $maintenance->starts_at->format('M d, Y H:i') }} - {{ $maintenance->ends_at->format('M d, Y H:i') }}
                                    </p>
                                </div>
                                <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                    {{ $maintenance->monitors->count() }} monitors affected
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="mt-4">
            {{ $maintenanceWindows->links() }}
        </div>
    @else
        <div class="mt-6 text-center rounded-lg border-2 border-dashed border-gray-300 p-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z" />
            </svg>
            <h3 class="mt-2 text-sm font-semibold text-gray-900">No {{ $filter }} maintenance windows</h3>
            <p class="mt-1 text-sm text-gray-500">Schedule maintenance to prevent false alerts during planned downtime.</p>
            <div class="mt-6">
                <a href="{{ route('maintenance.create') }}" class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                    <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                    </svg>
                    Schedule Maintenance
                </a>
            </div>
        </div>
    @endif
</x-app-layout>
