@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-zad-ink mb-1.5']) }}>
    {{ $value ?? $slot }}
</label>
