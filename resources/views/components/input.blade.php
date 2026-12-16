@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'rounded-xl border-zad-border bg-zad-bg/50 px-3.5 py-2.5 text-sm text-zad-ink placeholder:text-zad-faint transition focus:bg-white focus:border-zad-teal focus:ring-2 focus:ring-zad-teal/20']) !!}>
