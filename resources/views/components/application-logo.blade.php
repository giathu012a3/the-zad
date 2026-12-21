@props([
    'variant' => 'color',
    'markClass' => 'h-9 w-9 shrink-0',
    'textClass' => 'text-lg font-extrabold tracking-[-0.03em] text-zad-ink',
])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 shrink-0']) }}>
    <x-application-mark :variant="$variant" :class="$markClass" />
    <span class="{{ $textClass }}">{{ config('brand.wordmark') }}</span>
</span>
