@props([
'type' => 'button',
'variant' => 'primary'
])

@php
    $classes = match ($variant) {
        'secondary' => 'border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50',
        'danger' => 'bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700',
        'outline' => 'border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50',
        default => 'bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700',
    };
@endphp

<button type="{{ $type }}"
    {{ $attributes->merge(['class' => $classes . ' inline-flex cursor-pointer items-center justify-center rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2']) }}>

    {{ $slot }}

</button>