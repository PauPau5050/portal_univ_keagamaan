@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded font-label text-label-lg transition-all duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed';

    $variants = [
        'primary' => 'bg-light-primary text-light-on-primary hover:opacity-90 focus-visible:ring-light-primary',
        'accent' => 'bg-warm-gold text-on-warm-gold hover:opacity-90 focus-visible:ring-warm-gold',
        'outline' => 'border border-light-primary text-light-primary bg-light-surface hover:bg-light-primary-container focus-visible:ring-light-primary',
        'outline-neutral' => 'border border-light-outline-variant text-light-on-surface bg-light-surface hover:bg-light-surface-container focus-visible:ring-light-outline',
        'outline-light' => 'border border-on-emerald-brand text-on-emerald-brand bg-transparent hover:bg-on-emerald-brand/10 focus-visible:ring-on-emerald-brand',
        'danger' => 'bg-error text-on-error hover:opacity-90 focus-visible:ring-error',
    ];

    $classes = $base.' '.($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
