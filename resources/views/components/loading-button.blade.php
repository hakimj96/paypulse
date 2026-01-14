@props([
    'type' => 'submit',
    'loading' => false,
])

<button
    {{ $attributes->merge([
        'type' => $type,
        'class' => 'inline-flex items-center justify-center gap-2 rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all',
    ]) }}
    x-data="{ loading: {{ $loading ? 'true' : 'false' }} }"
    x-bind:disabled="loading"
    @click="loading = true"
>
    <span x-show="loading" class="loading-spinner"></span>
    <span x-bind:class="{ 'opacity-0': loading }">{{ $slot }}</span>
</button>
