@props(['status'])

@php
    $config = match ($status) {
        'upcoming' => [
            'label' => 'Mendatang',
            'classes' => 'bg-success-container text-on-success-container',
            'dot' => false,
        ],
        'ongoing' => [
            'label' => 'Berlangsung',
            'classes' => 'bg-warm-gold-soft text-on-warm-gold-soft',
            'dot' => true,
        ],
        default => [
            'label' => 'Selesai',
            'classes' => 'bg-light-surface-container text-light-on-surface-variant',
            'dot' => false,
        ],
    };
@endphp

<span role="status" {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label text-label-sm whitespace-nowrap '.$config['classes']]) }}>
    @if ($config['dot'])
        <span class="w-1.5 h-1.5 rounded-full bg-warm-gold shrink-0" aria-hidden="true"></span>
    @endif
    <span>{{ $config['label'] }}</span>
</span>
