@extends('layouts.shop')

@section('title', 'Giỏ hàng — The Zad')

@section('content')
<div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-10 pb-16 space-y-8">
    <div class="pt-4 border-b border-zad-border pb-6">
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-[-0.02em] text-zad-ink">
            Giỏ hàng của bạn.
        </h1>
        <p class="mt-1 text-sm text-zad-muted">Kiểm tra lại số lượng và chọn phương thức thanh toán phù hợp.</p>
    </div>

    @if ($cart->isEmpty())
        <div class="rounded-[26px] bg-white p-14 text-center shadow-[0_2px_12px_rgba(15,23,42,0.04)] space-y-4">
            <p class="text-lg font-bold text-zad-ink">Giỏ hàng đang trống</p>
            <p class="text-sm text-zad-muted">Hãy chọn vài sản phẩm ưng ý từ bộ sưu tập của The Zad.</p>
            <a href="{{ route('products.all') }}" class="inline-block rounded-full bg-zad-ink px-6 py-3 text-sm font-semibold text-white hover:bg-zad-teal transition-colors">
                Tiếp tục mua sắm
            </a>
        </div>
    @else
        @php $totalprice = 0; @endphp
        <div class="grid gap-8 lg:grid-cols-12 items-start">
            <div class="lg:col-span-8 space-y-4">
                @foreach ($cart as $item)
                    @php
                        $lineTotal = $item->product
                            ? $item->product->effectivePrice() * $item->quantity
                            : (int) $item->price;
                        $totalprice += $lineTotal;
                    @endphp
                    <div data-cart-row="{{ $item->id }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-[22px] bg-white p-4 sm:p-5 shadow-[0_2px_12px_rgba(15,23,42,0.04)] transition-all duration-200">
                        <div class="flex items-center gap-4 min-w-0">
                            <img src="{{ asset('product/' . $item->image) }}" alt="{{ $item->product_title }}"
                                 class="h-20 w-20 rounded-2xl object-cover bg-zad-frame shrink-0">
                            <div class="min-w-0">
                                <h2 class="text-base font-bold text-zad-ink truncate">{{ $item->product_title }}</h2>
                                @if ($item->product)
                                    <p class="mt-0.5 font-mono text-xs text-zad-faint tabular-nums">
                                        Đơn giá: @vnd($item->product->effectivePrice())
                                    </p>
                                @endif
                                <p data-line-total="{{ $item->id }}" class="mt-1.5 font-mono text-sm font-bold text-zad-teal tabular-nums sm:hidden">
                                    @vnd($lineTotal)
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-4">
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" data-ajax-cart="update" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label for="cart-qty-{{ $item->id }}" class="sr-only">Số lượng {{ $item->product_title }}</label>
                                <div class="inline-flex items-center rounded-full border border-zad-border bg-zad-frame p-0.5">
                                    <button type="button" data-qty-step="-1" aria-label="Giảm số lượng {{ $item->product_title }}"
                                            class="flex h-7 w-7 items-center justify-center rounded-full bg-white text-sm font-bold text-zad-ink hover:text-zad-teal transition-colors">
                                        −
                                    </button>
                                    <input id="cart-qty-{{ $item->id }}" type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                           @if ($item->product) max="{{ max(1, $item->product->quantity) }}" @endif
                                           class="w-11 border-0 bg-transparent py-1 text-center font-mono text-sm font-semibold tabular-nums focus:ring-0">
                                    <button type="button" data-qty-step="1" aria-label="Tăng số lượng {{ $item->product_title }}"
                                            class="flex h-7 w-7 items-center justify-center rounded-full bg-white text-sm font-bold text-zad-ink hover:text-zad-teal transition-colors">
                                        +
                                    </button>
                                </div>
                                <noscript>
                                    <button type="submit" class="rounded-full border border-zad-border bg-white px-3 py-1.5 text-xs font-semibold text-zad-ink">
                                        Cập nhật
                                    </button>
                                </noscript>
                            </form>

                            <span data-line-total="{{ $item->id }}" class="hidden sm:inline-block min-w-[110px] text-right font-mono text-base font-bold text-zad-ink tabular-nums">
                                @vnd($lineTotal)
                            </span>

                            <form action="{{ route('cart.remove', $item->id) }}" method="POST" data-ajax-cart="remove">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="Xóa {{ $item->product_title }}"
                                        class="rounded-full border border-red-200 bg-zad-accentSoft px-3.5 py-1.5 text-xs font-semibold text-zad-accent hover:bg-red-100 transition-colors">
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="lg:col-span-4 lg:sticky lg:top-24 rounded-[26px] bg-white p-6 sm:p-7 shadow-[0_2px_12px_rgba(15,23,42,0.05)] space-y-5">
                <h2 class="text-lg font-bold text-zad-ink">Tóm tắt thanh toán</h2>

                <div class="space-y-3 border-t border-b border-zad-border py-4 text-sm">
                    <div class="flex items-center justify-between text-zad-muted">
                        <span>Tạm tính</span>
                        <span data-cart-total class="font-mono tabular-nums">@vnd($totalprice)</span>
                    </div>
                    <div class="flex items-center justify-between text-zad-muted">
                        <span>Vận chuyển tiêu chuẩn</span>
                        <span class="font-semibold text-zad-teal">Miễn phí</span>
                    </div>
                    <div class="flex items-center justify-between pt-2 text-base font-bold text-zad-ink">
                        <span>Tổng cộng</span>
                        <span data-cart-total class="font-mono text-2xl text-zad-ink tabular-nums">@vnd($totalprice)</span>
                    </div>
                </div>

                <div class="space-y-3">
                    <form action="{{ route('order.cash') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full rounded-full bg-zad-ink px-5 py-3.5 text-sm font-semibold text-white hover:bg-zad-teal transition-colors">
                            Đặt hàng COD (Thanh toán khi nhận)
                        </button>
                    </form>
                    <a href="{{ route('order.stripe') }}" class="block w-full rounded-full border border-zad-border bg-zad-frame px-5 py-3.5 text-center text-sm font-semibold text-zad-ink hover:border-zad-ink transition-colors">
                        Thanh toán bằng thẻ (Stripe)
                    </a>
                </div>
            </aside>
        </div>
    @endif
</div>
@endsection
