<article class="group relative flex flex-col rounded-[18px] sm:rounded-[22px] bg-white p-2.5 sm:p-3.5 shadow-[0_2px_12px_rgba(15,23,42,0.05)] transition-all duration-200 hover:-translate-y-1 hover:shadow-[0_12px_28px_rgba(15,23,42,0.08)]">
    <div class="relative aspect-square overflow-hidden rounded-[13px] sm:rounded-[16px] bg-zad-frame">
        <a href="{{ route('products.details', $item->id) }}" class="block h-full w-full">
            <img src="{{ asset('product/' . $item->image) }}"
                 alt="{{ $item->title }}"
                 loading="lazy"
                 decoding="async"
                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
        </a>

        @if ($item->hasDiscount())
            @php
                $discountPct = max(1, (int) round((($item->price - $item->discount_price) / max(1, $item->price)) * 100));
            @endphp
            <span class="absolute top-2 left-2 sm:top-3 sm:left-3 rounded-full bg-white/95 backdrop-blur-xs px-2 py-0.5 sm:px-2.5 sm:py-1 font-mono text-[10px] sm:text-[11px] font-semibold text-zad-accent tabular-nums shadow-sm">
                -{{ $discountPct }}%
            </span>
        @endif

        @if ($item->quantity > 0)
            <form action="{{ route('cart.add', $item->id) }}" method="POST" data-ajax-cart="add" class="absolute bottom-2 right-2 sm:bottom-3 sm:right-3">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button type="submit"
                        aria-label="Thêm {{ $item->title }} vào giỏ hàng"
                        class="flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-full bg-zad-ink text-white shadow-md transition-all hover:bg-zad-teal hover:scale-105">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                    </svg>
                </button>
            </form>
        @endif
    </div>

    <div class="flex flex-1 flex-col justify-between px-1 pt-2.5 sm:px-1.5 sm:pt-4 pb-1">
        <div>
            <div class="flex items-center justify-between gap-1 text-[11px] sm:text-xs">
                <span class="font-medium text-zad-faint truncate">{{ $item->category }}</span>
                @if ($item->quantity > 0)
                    <span class="inline-flex items-center gap-1 font-medium text-[#2F8A3E] shrink-0">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#2F8A3E]" aria-hidden="true"></span>
                        <span class="hidden sm:inline">Còn hàng</span>
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 font-medium text-zad-accent shrink-0">
                        <span class="h-1.5 w-1.5 rounded-full bg-zad-accent" aria-hidden="true"></span>
                        <span>Hết</span>
                    </span>
                @endif
            </div>

            <h3 class="mt-1 sm:mt-1.5 text-[13px] sm:text-[15px] font-bold leading-snug text-zad-ink line-clamp-2">
                <a href="{{ route('products.details', $item->id) }}" class="hover:text-zad-teal transition-colors">
                    {{ $item->title }}
                </a>
            </h3>
        </div>

        <div class="mt-2 sm:mt-3 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
            <span class="font-mono text-sm sm:text-base font-bold text-zad-ink tabular-nums">
                @vnd($item->effectivePrice())
            </span>
            @if ($item->hasDiscount())
                <span class="font-mono text-[11px] sm:text-xs text-zad-faint line-through tabular-nums">
                    @vnd($item->price)
                </span>
            @endif
        </div>
    </div>
</article>
