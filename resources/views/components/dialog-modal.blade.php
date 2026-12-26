@props(['id' => null, 'maxWidth' => null])

<x-modal :id="$id" :maxWidth="$maxWidth" {{ $attributes }}>
    <div class="px-6 py-5">
        <div class="text-lg font-bold tracking-[-0.015em] text-zad-ink">
            {{ $title }}
        </div>

        <div class="mt-3 text-sm text-zad-muted">
            {{ $content }}
        </div>
    </div>

    <div class="flex flex-row justify-end gap-2.5 px-6 py-4 bg-zad-bg/70 border-t border-black/[0.05] text-right">
        {{ $footer }}
    </div>
</x-modal>
