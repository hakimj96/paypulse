@props([
    'type' => 'text',
    'count' => 1,
    'class' => '',
])

@php
    $baseClasses = 'animate-pulse bg-gray-200 rounded';

    $typeClasses = match($type) {
        'text' => 'h-4 w-3/4',
        'title' => 'h-6 w-1/2',
        'avatar' => 'h-10 w-10 rounded-full',
        'button' => 'h-10 w-24',
        'card' => 'h-32 w-full',
        'stat' => 'h-20 w-full',
        'table-row' => 'h-12 w-full',
        'image' => 'h-48 w-full',
        'badge' => 'h-6 w-16',
        default => 'h-4 w-full',
    };
@endphp

@for($i = 0; $i < $count; $i++)
    <div {{ $attributes->merge(['class' => "$baseClasses $typeClasses $class"]) }}></div>
@endfor
