@props(['submit'])

<div {{ $attributes->merge(['class' => 'bg-white rounded-[22px] border border-black/[0.06] shadow-sm overflow-hidden']) }}>
    <div class="px-6 py-5 sm:px-7 border-b border-black/[0.05]">
        <h3 class="text-lg font-bold tracking-[-0.015em] text-zad-ink">{{ $title }}</h3>
        <p class="mt-1 text-sm text-zad-muted">{{ $description }}</p>
    </div>

    <form wire:submit.prevent="{{ $submit }}">
        <div class="px-6 py-6 sm:px-7">
            <div class="grid grid-cols-6 gap-5">
                {{ $form }}
            </div>
        </div>

        @if (isset($actions))
            <div class="flex items-center justify-end gap-3 px-6 py-4 sm:px-7 bg-zad-bg/70 border-t border-black/[0.05]">
                {{ $actions }}
            </div>
        @endif
    </form>
</div>
