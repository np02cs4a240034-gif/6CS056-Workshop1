@props([
'type' => 'button',
'variant' => 'primary'
])

<button type="{{ $type }}"
    {{ $attributes->merge(['class' => match ($variant) {
        'secondary' => 'inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50',
        'danger' => 'inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700',
        default => 'inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2',
    }]) }}>

    {{ $slot }}

</button>