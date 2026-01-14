@props([
    'type' => 'card',
])

@if($type === 'dashboard-stats')
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @for($i = 0; $i < 4; $i++)
            <div class="bg-white overflow-hidden shadow rounded-lg animate-pulse">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="h-12 w-12 bg-gray-200 rounded-md"></div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <div class="h-4 bg-gray-200 rounded w-20 mb-2"></div>
                            <div class="h-6 bg-gray-200 rounded w-16"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endfor
    </div>
@elseif($type === 'monitor-list')
    <div class="bg-white shadow overflow-hidden sm:rounded-md animate-pulse">
        <ul role="list" class="divide-y divide-gray-200">
            @for($i = 0; $i < 5; $i++)
                <li class="px-4 py-4 sm:px-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center min-w-0 gap-x-4">
                            <div class="h-10 w-10 bg-gray-200 rounded-full"></div>
                            <div class="min-w-0 flex-auto">
                                <div class="h-4 bg-gray-200 rounded w-32 mb-2"></div>
                                <div class="h-3 bg-gray-200 rounded w-48"></div>
                            </div>
                        </div>
                        <div class="flex items-center gap-x-4">
                            <div class="h-6 w-16 bg-gray-200 rounded-full"></div>
                            <div class="h-4 w-12 bg-gray-200 rounded"></div>
                        </div>
                    </div>
                </li>
            @endfor
        </ul>
    </div>
@elseif($type === 'incident-list')
    <div class="space-y-4 animate-pulse">
        @for($i = 0; $i < 4; $i++)
            <div class="bg-white shadow sm:rounded-lg p-6">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="h-6 w-20 bg-gray-200 rounded-full"></div>
                            <div class="h-4 w-24 bg-gray-200 rounded"></div>
                        </div>
                        <div class="h-5 bg-gray-200 rounded w-64 mb-2"></div>
                        <div class="h-4 bg-gray-200 rounded w-40"></div>
                    </div>
                    <div class="h-8 w-20 bg-gray-200 rounded"></div>
                </div>
            </div>
        @endfor
    </div>
@elseif($type === 'table')
    <div class="bg-white shadow overflow-hidden sm:rounded-lg animate-pulse">
        <div class="px-4 py-5 border-b border-gray-200">
            <div class="h-6 bg-gray-200 rounded w-40"></div>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    @for($i = 0; $i < 5; $i++)
                        <th class="px-6 py-3">
                            <div class="h-4 bg-gray-200 rounded w-20"></div>
                        </th>
                    @endfor
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @for($row = 0; $row < 5; $row++)
                    <tr>
                        @for($col = 0; $col < 5; $col++)
                            <td class="px-6 py-4">
                                <div class="h-4 bg-gray-200 rounded w-full"></div>
                            </td>
                        @endfor
                    </tr>
                @endfor
            </tbody>
        </table>
    </div>
@elseif($type === 'analytics')
    <div class="space-y-6 animate-pulse">
        {{-- Stats row --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-4">
            @for($i = 0; $i < 4; $i++)
                <div class="bg-white overflow-hidden shadow rounded-lg p-5">
                    <div class="h-4 bg-gray-200 rounded w-24 mb-2"></div>
                    <div class="h-8 bg-gray-200 rounded w-16"></div>
                </div>
            @endfor
        </div>
        {{-- Chart --}}
        <div class="bg-white shadow rounded-lg p-6">
            <div class="h-6 bg-gray-200 rounded w-32 mb-4"></div>
            <div class="h-64 bg-gray-200 rounded"></div>
        </div>
    </div>
@elseif($type === 'card')
    <div class="bg-white shadow sm:rounded-lg animate-pulse">
        <div class="px-4 py-5 sm:p-6">
            <div class="h-6 bg-gray-200 rounded w-1/3 mb-4"></div>
            <div class="space-y-3">
                <div class="h-4 bg-gray-200 rounded w-full"></div>
                <div class="h-4 bg-gray-200 rounded w-5/6"></div>
                <div class="h-4 bg-gray-200 rounded w-4/6"></div>
            </div>
        </div>
    </div>
@elseif($type === 'form')
    <div class="bg-white shadow sm:rounded-lg animate-pulse">
        <div class="px-4 py-5 sm:p-6">
            <div class="h-6 bg-gray-200 rounded w-1/4 mb-6"></div>
            <div class="space-y-6">
                @for($i = 0; $i < 4; $i++)
                    <div>
                        <div class="h-4 bg-gray-200 rounded w-24 mb-2"></div>
                        <div class="h-10 bg-gray-200 rounded w-full"></div>
                    </div>
                @endfor
            </div>
            <div class="mt-6 flex justify-end">
                <div class="h-10 bg-gray-200 rounded w-24"></div>
            </div>
        </div>
    </div>
@endif
