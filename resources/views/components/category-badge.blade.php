@props(['category', 'inverted' => false])

@php
    $classes = $inverted
        ? 'bg-on-emerald-brand/15 text-on-emerald-brand'
        : 'bg-light-primary-container text-light-on-primary-container';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-3 py-1 rounded-full font-label text-label-sm whitespace-nowrap '.$classes]) }}>
    {{ $category }}
</span>
