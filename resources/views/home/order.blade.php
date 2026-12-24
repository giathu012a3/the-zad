@extends('layouts.shop')

@section('title', 'Đơn hàng của tôi — The Zad')

@section('content')
<div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-10 pb-16 space-y-8">
    <div class="pt-4 border-b border-zad-border pb-6">
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-[-0.02em] text-zad-ink">Đơn hàng của tôi.</h1>
        <p class="mt-1 text-sm text-zad-muted">Theo dõi trạng thái thanh toán, giao hàng và hủy đơn đang xử lý.</p>
    </div>

    @if ($order->isEmpty())
        <div class="rounded-[26px] bg-white p-14 text-center shadow-[0_2px_12px_rgba(15,23,42,0.04)] space-y-4">
            <p class="text-lg font-bold text-zad-ink">Bạn chưa có đơn hàng nào</p>
            <p class="text-sm text-zad-muted">Khám phá các sản phẩm của The Zad để đặt đơn đầu tiên.</p>
            <a href="{{ route('products.all') }}" class="inline-block rounded-full bg-zad-ink px-6 py-3 text-sm font-semibold text-white hover:bg-zad-teal">
                Mua sắm ngay
            </a>
        </div>
    @else
        {{-- Mobile stacked order cards --}}
        <div class="md:hidden space-y-3">
            @foreach ($order as $item)
                <article class="rounded-[20px] bg-white p-4 shadow-[0_2px_12px_rgba(15,23,42,0.05)] space-y-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('product/' . $item->image) }}" alt="{{ $item->product_title }}" class="h-14 w-14 rounded-xl object-cover bg-zad-frame shrink-0">
                        <div class="min-w-0 flex-1">
                            <h2 class="text-sm font-bold text-zad-ink truncate">{{ $item->product_title }}</h2>
                            <p class="mt-0.5 font-mono text-xs text-zad-muted tabular-nums">SL: {{ $item->quantity }} · <span class="font-bold text-zad-ink">@vnd($item->price)</span></p>
                        </div>
                    </div>

                    <p class="text-xs text-zad-muted">{{ $item->address }}</p>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-1 border-t border-zad-border">
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ in_array($item->payment_status, [\App\Models\Order::PAYMENT_PAID, 'Đã Thanh toán']) ? 'bg-zad-tealSoft text-zad-teal' : 'bg-zad-frame text-zad-muted' }}">
                            {{ $item->payment_status }}
                        </span>
                        @if ($item->delivery_status === \App\Models\Order::STATUS_DELIVERED)
                            <span class="inline-flex rounded-full bg-zad-tealSoft px-2.5 py-0.5 text-[11px] font-semibold text-zad-teal">{{ $item->delivery_status }}</span>
                        @elseif ($item->delivery_status === \App\Models\Order::STATUS_CANCELLED)
                            <span class="inline-flex rounded-full bg-zad-accentSoft px-2.5 py-0.5 text-[11px] font-semibold text-zad-accent">{{ $item->delivery_status }}</span>
                        @else
                            <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">{{ $item->delivery_status }}</span>
                        @endif
                    </div>

                    @if ($item->delivery_status === \App\Models\Order::STATUS_PENDING)
                        <form action="{{ route('order.cancel', $item->id) }}" method="POST"
                              onsubmit="return confirm('Bạn có chắc muốn hủy đơn hàng này?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full rounded-full border border-red-200 bg-zad-accentSoft py-2 text-xs font-semibold text-zad-accent">
                                Hủy đơn hàng
                            </button>
                        </form>
                    @endif
                </article>
            @endforeach
        </div>

        <div tabindex="0" role="region" aria-label="Danh sách đơn hàng của bạn" class="hidden md:block overflow-x-auto rounded-[22px] bg-white shadow-[0_2px_12px_rgba(15,23,42,0.04)]">
            <table class="min-w-full divide-y divide-zad-border text-sm">
                <thead class="bg-zad-frame/70 text-left text-xs font-semibold uppercase tracking-wider text-zad-faint">
                    <tr>
                        <th scope="col" class="px-5 py-4">Sản phẩm</th>
                        <th scope="col" class="px-5 py-4 text-center">Số lượng</th>
                        <th scope="col" class="px-5 py-4 text-right">Tổng tiền</th>
                        <th scope="col" class="px-5 py-4">Địa chỉ</th>
                        <th scope="col" class="px-5 py-4">Thanh toán</th>
                        <th scope="col" class="px-5 py-4">Trạng thái</th>
                        <th scope="col" class="px-5 py-4 text-right">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zad-border">
                    @foreach ($order as $item)
                        <tr class="hover:bg-zad-bg/50 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('product/' . $item->image) }}" alt="{{ $item->product_title }}" class="h-12 w-12 rounded-xl object-cover bg-zad-frame shrink-0">
                                    <span class="font-bold text-zad-ink">{{ $item->product_title }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-center font-mono tabular-nums">{{ $item->quantity }}</td>
                            <td class="px-5 py-4 text-right font-mono font-bold text-zad-ink tabular-nums whitespace-nowrap">@vnd($item->price)</td>
                            <td class="px-5 py-4 text-zad-muted max-w-[220px]">{{ $item->address }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ in_array($item->payment_status, [\App\Models\Order::PAYMENT_PAID, 'Đã Thanh toán']) ? 'bg-zad-tealSoft text-zad-teal' : 'bg-zad-frame text-zad-muted' }}">
                                    {{ $item->payment_status }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                @if ($item->delivery_status === \App\Models\Order::STATUS_DELIVERED)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-zad-tealSoft px-3 py-1 text-xs font-semibold text-zad-teal">
                                        <span class="h-1.5 w-1.5 rounded-full bg-zad-teal" aria-hidden="true"></span>
                                        {{ $item->delivery_status }}
                                    </span>
                                @elseif ($item->delivery_status === \App\Models\Order::STATUS_CANCELLED)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-zad-accentSoft px-3 py-1 text-xs font-semibold text-zad-accent">
                                        <span class="h-1.5 w-1.5 rounded-full bg-zad-accent" aria-hidden="true"></span>
                                        {{ $item->delivery_status }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-600" aria-hidden="true"></span>
                                        {{ $item->delivery_status }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                @if ($item->delivery_status === \App\Models\Order::STATUS_PENDING)
                                    <form action="{{ route('order.cancel', $item->id) }}" method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn hủy đơn hàng này?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-full border border-red-200 bg-zad-accentSoft px-3.5 py-1.5 text-xs font-semibold text-zad-accent hover:bg-red-100">
                                            Hủy đơn
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-zad-faint">Không khả dụng</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
