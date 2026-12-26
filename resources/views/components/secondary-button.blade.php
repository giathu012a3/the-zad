<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center rounded-full border border-zad-border bg-white px-5 py-2.5 text-sm font-semibold text-zad-ink transition hover:bg-zad-frame focus:outline-none focus:ring-2 focus:ring-zad-teal/20 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
