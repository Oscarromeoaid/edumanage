@props(['active'])

@php
$classes = ($active ?? false)
    ? 'inline-flex items-center rounded-full bg-amber-300 px-4 py-2 text-sm font-semibold text-stone-950 transition'
    : 'inline-flex items-center rounded-full px-4 py-2 text-sm font-medium text-stone-300 transition hover:bg-white/5 hover:text-white';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
