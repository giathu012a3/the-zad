<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center rounded-full bg-zad-accent px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#A30E34] focus:outline-none focus:ring-2 focus:ring-zad-accent/30 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
