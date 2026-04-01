@props(['active'])

@php
$classes = ($active ?? false)
    ? 'block w-full rounded-2xl bg-amber-300 px-4 py-3 text-start text-sm font-semibold text-stone-950'
    : 'block w-full rounded-2xl px-4 py-3 text-start text-sm font-medium text-stone-200 hover:bg-white/5';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
