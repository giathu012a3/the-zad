@props(['variant' => 'color'])

<svg viewBox="0 0 256 256" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => 'h-8 w-8']) }} aria-hidden="true">
    @if ($variant === 'white')
        <path fill="#FFFFFF" d="M 50.5 36 H 216 L 128.2 188 H 222 L 203.5 220 H 67.8 L 155.5 68 H 108 V 112.2 L 74 171.1 V 68 H 32 Z" />
    @elseif ($variant === 'black')
        <path fill="#111113" d="M 50.5 36 H 216 L 128.2 188 H 222 L 203.5 220 H 67.8 L 155.5 68 H 108 V 112.2 L 74 171.1 V 68 H 32 Z" />
    @else
        <path fill="#111113" d="M 50.5 36 H 216 L 197.5 68 H 108 V 112.2 L 74 171.1 V 68 H 32 Z" />
        <path fill="#0F766E" d="M 155.5 68 H 197.5 L 128.2 188 H 86.3 Z" />
        <path fill="#111113" d="M 86.3 188 H 222 L 203.5 220 H 67.8 Z" />
    @endif
</svg>
