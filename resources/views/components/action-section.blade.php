<div {{ $attributes->merge(['class' => 'bg-white rounded-[22px] border border-black/[0.06] shadow-sm overflow-hidden']) }}>
    <div class="px-6 py-5 sm:px-7 border-b border-black/[0.05]">
        <h3 class="text-lg font-bold tracking-[-0.015em] text-zad-ink">{{ $title }}</h3>
        <p class="mt-1 text-sm text-zad-muted">{{ $description }}</p>
    </div>

    <div class="px-6 py-6 sm:px-7">
        {{ $content }}
    </div>
</div>
