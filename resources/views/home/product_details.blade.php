@extends('layouts.shop')

@section('title', $product->title . ' — The Zad')

@section('content')
<div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-10 pb-32 lg:pb-16 space-y-12 lg:space-y-14">
    <nav aria-label="Breadcrumb" class="pt-2 flex items-center gap-2 text-xs sm:text-sm text-zad-faint">
        <a href="{{ route('home') }}" class="hover:text-zad-ink">Trang chủ</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('products.all') }}" class="hover:text-zad-ink">Sản phẩm</a>
        <span aria-hidden="true">/</span>
        <span class="text-zad-ink font-medium truncate">{{ $product->title }}</span>
    </nav>

    <section class="grid gap-10 lg:grid-cols-12 items-start">
        <div class="lg:col-span-7">
            <div class="aspect-square overflow-hidden rounded-[26px] bg-zad-frame shadow-[0_2px_12px_rgba(15,23,42,0.04)]">
                <img src="{{ asset('product/' . $product->image) }}"
                     alt="{{ $product->title }}"
                     fetchpriority="high"
                     class="h-full w-full object-cover">
            </div>
        </div>

        <div class="lg:col-span-5 lg:sticky lg:top-24 rounded-[26px] bg-white p-6 sm:p-8 shadow-[0_2px_12px_rgba(15,23,42,0.05)] space-y-6">
            <div class="flex items-center justify-between gap-2">
                <span class="rounded-full bg-zad-frame px-3 py-1 text-xs font-semibold text-zad-muted">
                    {{ $product->category }}
                </span>
                @if ($product->quantity > 0)
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#2F8A3E]">
                        <span class="h-2 w-2 rounded-full bg-[#2F8A3E]" aria-hidden="true"></span>
                        Còn {{ $product->quantity }} sản phẩm
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-zad-accent">
                        <span class="h-2 w-2 rounded-full bg-zad-accent" aria-hidden="true"></span>
                        Tạm hết hàng
                    </span>
                @endif
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-[-0.02em] text-zad-ink leading-tight">
                {{ $product->title }}
            </h1>

            <div class="flex items-baseline gap-3">
                <span class="font-mono text-3xl font-bold text-zad-ink tabular-nums">
                    @vnd($product->effectivePrice())
                </span>
                @if ($product->hasDiscount())
                    <span class="font-mono text-base text-zad-faint line-through tabular-nums">
                        @vnd($product->price)
                    </span>
                @endif
            </div>

            <div class="border-t border-zad-border pt-5 space-y-2">
                <h2 class="text-xs font-bold uppercase tracking-wider text-zad-faint">Mô tả chi tiết</h2>
                <p class="text-sm leading-relaxed text-zad-muted whitespace-pre-line">{{ $product->description }}</p>
            </div>

            <div class="border-t border-zad-border pt-6" x-data="{ qty: 1, max: {{ max(1, (int) $product->quantity) }} }">
                @if ($product->quantity > 0)
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" data-ajax-cart="add" class="space-y-4">
                        @csrf
                        <div class="flex items-center justify-between">
                            <label for="detail-qty" class="text-sm font-semibold text-zad-ink">Số lượng</label>
                            <div class="inline-flex items-center rounded-full border border-zad-border bg-zad-frame p-1">
                                <button type="button" @click="qty = Math.max(1, qty - 1)" aria-label="Giảm số lượng"
                                        class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-zad-ink shadow-xs hover:text-zad-teal">
                                    −
                                </button>
                                <input id="detail-qty" type="number" name="quantity" x-model.number="qty" min="1" max="{{ $product->quantity }}"
                                       class="w-12 border-0 bg-transparent text-center font-mono text-sm font-bold text-zad-ink tabular-nums focus:ring-0">
                                <button type="button" @click="qty = Math.min(max, qty + 1)" aria-label="Tăng số lượng"
                                        class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-zad-ink shadow-xs hover:text-zad-teal">
                                    +
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="w-full rounded-full bg-zad-ink px-6 py-3.5 text-sm font-semibold text-white hover:bg-zad-teal transition-colors">
                            Thêm vào giỏ hàng
                        </button>
                    </form>
                @else
                    <button type="button" disabled class="w-full rounded-full bg-zad-frame px-6 py-3.5 text-sm font-semibold text-zad-faint cursor-not-allowed">
                        Sản phẩm tạm hết hàng
                    </button>
                @endif
            </div>
        </div>
    </section>

    <section aria-labelledby="product-comments-heading" class="rounded-[26px] bg-white p-6 sm:p-10 shadow-[0_2px_12px_rgba(15,23,42,0.04)] space-y-6">
        <div>
            <h2 id="product-comments-heading" class="text-xl font-bold tracking-tight text-zad-ink">Đánh giá &amp; bình luận sản phẩm</h2>
            <p class="mt-1 text-sm text-zad-muted">Tổng hợp phản hồi từ khách hàng đã xem và mua sản phẩm này.</p>
        </div>

        <form action="{{ route('comment.product.add', $product->id) }}" method="POST" class="space-y-3 max-w-2xl">
            @csrf
            <label for="prod-comment" class="block text-sm font-medium text-zad-ink">Viết bình luận của bạn</label>
            <textarea id="prod-comment" name="comment" rows="3" required
                      placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm..."
                      class="w-full rounded-2xl border border-zad-border bg-zad-frame/70 px-4 py-3 text-sm text-zad-ink placeholder:text-zad-faint focus:border-zad-teal focus:bg-white focus:ring-0">{{ old('comment') }}</textarea>
            <button type="submit" class="rounded-full bg-zad-ink px-6 py-2.5 text-sm font-semibold text-white hover:bg-zad-teal transition-colors">
                Gửi bình luận
            </button>
        </form>

        <div class="space-y-4">
            @forelse ($comment_product as $singleComment)
                <div x-data="{ openReply: false }" class="rounded-2xl border border-zad-border bg-zad-bg/60 p-5 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-bold text-zad-ink">{{ $singleComment->name }}</span>
                        <span class="text-xs text-zad-faint">{{ optional($singleComment->created_at)->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-zad-muted leading-relaxed">{{ $singleComment->comments }}</p>
                    <button type="button" @click="openReply = !openReply" class="text-xs font-semibold text-zad-teal hover:underline">
                        Trả lời
                    </button>

                    @if ($singleComment->replies->isNotEmpty())
                        <div class="mt-3 space-y-2 border-l-2 border-zad-tealBorder pl-4">
                            @foreach ($singleComment->replies as $rep)
                                <div class="rounded-xl bg-white p-3.5 border border-zad-border">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-zad-ink">{{ $rep->name }}</span>
                                        <span class="text-xs text-zad-faint">{{ optional($rep->created_at)->diffForHumans() }}</span>
                                    </div>
                                    <p class="mt-1 text-sm text-zad-muted">{{ $rep->reyly }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <form x-show="openReply" x-transition style="display: none;" action="{{ route('reply.product.add', $product->id) }}" method="POST" class="pt-2 space-y-2">
                        @csrf
                        <input type="hidden" name="commentId" value="{{ $singleComment->id }}">
                        <label for="prod-reply-{{ $singleComment->id }}" class="sr-only">Nội dung phản hồi</label>
                        <textarea id="prod-reply-{{ $singleComment->id }}" name="reply" rows="2" required
                                  placeholder="Nhập phản hồi..."
                                  class="w-full rounded-xl border border-zad-border bg-white px-3.5 py-2 text-sm text-zad-ink focus:border-zad-teal focus:ring-0"></textarea>
                        <div class="flex items-center gap-2">
                            <button type="submit" class="rounded-full bg-zad-ink px-4 py-1.5 text-xs font-semibold text-white hover:bg-zad-teal">Gửi phản hồi</button>
                            <button type="button" @click="openReply = false" class="rounded-full px-3 py-1.5 text-xs font-medium text-zad-muted hover:text-zad-ink">Đóng</button>
                        </div>
                    </form>
                </div>
            @empty
                <p class="text-sm text-zad-faint">Chưa có bình luận nào cho sản phẩm này.</p>
            @endforelse

            <div class="pt-2">
                {{ $comment_product->withQueryString()->links() }}
            </div>
        </div>
    </section>
</div>

{{-- Sticky Mobile Purchase Bar (< lg) --}}
<div class="lg:hidden fixed bottom-[56px] inset-x-0 z-30 border-t border-zad-border bg-white/95 backdrop-blur-md px-4 py-2.5 shadow-[0_-4px_16px_rgba(17,17,19,0.06)]">
    <div class="flex items-center justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-medium text-zad-faint truncate">{{ $product->title }}</p>
            <p class="font-mono text-base font-bold text-zad-ink tabular-nums">@vnd($product->effectivePrice())</p>
        </div>
        @if ($product->quantity > 0)
            <form action="{{ route('cart.add', $product->id) }}" method="POST" data-ajax-cart="add" class="shrink-0">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="rounded-full bg-zad-ink px-5 py-2.5 text-xs font-semibold text-white hover:bg-zad-teal transition-colors">
                    Thêm vào giỏ
                </button>
            </form>
        @else
            <span class="rounded-full bg-zad-frame px-4 py-2 text-xs font-semibold text-zad-faint shrink-0">Hết hàng</span>
        @endif
    </div>
</div>
@endsection
