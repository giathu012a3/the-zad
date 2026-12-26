<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-full bg-zad-ink px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-zad-teal focus:outline-none focus:ring-2 focus:ring-zad-teal/30 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
