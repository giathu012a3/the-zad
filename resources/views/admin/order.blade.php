@extends('layouts.admin')

@section('title', 'Quản lý đơn hàng — The Zad')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">Quản lý đơn hàng</h1>
        <p class="mt-1 text-sm text-[#64748B]">Cập nhật trạng thái giao hàng, xuất hóa đơn PDF và gửi email thông báo.</p>
    </div>

    <form action="{{ route('admin.order.search') }}" method="GET" class="flex flex-wrap gap-2 max-w-xl">
        <label for="search-order" class="sr-only">Tìm kiếm đơn hàng</label>
        <input id="search-order" type="search" name="search" value="{{ request('search') }}"
               placeholder="Tìm theo tên khách, số điện thoại hoặc sản phẩm..."
               class="flex-1 min-w-[220px] rounded-full border border-zad-adminBorder bg-white px-4 py-2 text-sm text-[#0F172A] focus:border-zad-adminTeal focus:ring-0">
        <button type="submit" class="rounded-full bg-[#0F172A] px-5 py-2 text-sm font-semibold text-white hover:bg-zad-adminTeal transition-colors">
            Tìm kiếm
        </button>
    </form>

    {{-- Mobile stacked order cards --}}
    <div class="md:hidden space-y-3">
        @forelse ($order as $item)
            <article class="rounded-2xl border border-zad-adminBorder bg-white p-4 shadow-[0_1px_8px_rgba(15,23,42,0.04)] space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-[#0F172A] truncate">{{ $item->name }}</p>
                        <p class="text-xs text-[#64748B] truncate">{{ $item->phone }} · {{ $item->email }}</p>
                    </div>
                    <span class="font-mono text-sm font-bold text-[#0F172A] tabular-nums shrink-0">@vnd($item->price)</span>
                </div>

                <div class="flex items-center gap-3">
                    @if ($item->image)
                        <img src="{{ asset('product/' . $item->image) }}" alt="{{ $item->product_title }}" loading="lazy" class="h-11 w-11 rounded-lg object-cover border border-zad-adminBorder shrink-0">
                    @endif
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-[#0F172A] truncate">{{ $item->product_title }}</p>
                        <p class="text-xs text-[#64748B]">SL: {{ $item->quantity }} · {{ $item->address }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ in_array($item->payment_status, [\App\Models\Order::PAYMENT_PAID, 'Đã Thanh toán']) ? 'bg-zad-adminTealSoft text-zad-adminTealDark' : 'bg-slate-100 text-[#64748B]' }}">
                        {{ $item->payment_status }}
                    </span>
                    @if ($item->delivery_status === \App\Models\Order::STATUS_DELIVERED)
                        <span class="inline-flex rounded-full bg-[#DCFCE7] text-[#16A34A] px-2.5 py-0.5 text-[11px] font-semibold">{{ $item->delivery_status }}</span>
                    @elseif ($item->delivery_status === \App\Models\Order::STATUS_CANCELLED)
                        <span class="inline-flex rounded-full bg-[#FEE2E2] text-[#DC2626] px-2.5 py-0.5 text-[11px] font-semibold">{{ $item->delivery_status }}</span>
                    @else
                        <span class="inline-flex rounded-full bg-amber-50 text-amber-800 px-2.5 py-0.5 text-[11px] font-semibold">{{ $item->delivery_status }}</span>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-zad-adminBorder">
                    @if ($item->delivery_status === \App\Models\Order::STATUS_PENDING)
                        <form action="{{ route('admin.order.delivered', $item->id) }}" method="POST"
                              onsubmit="return confirm('Xác nhận đơn hàng đã được giao thành công?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-full bg-zad-adminTeal px-3 py-1.5 text-xs font-semibold text-white">Giao hàng</button>
                        </form>
                    @endif
                    <a href="{{ route('admin.order.pdf', $item->id) }}" class="rounded-full border border-zad-adminBorder px-3 py-1.5 text-xs font-medium text-[#0F172A]">PDF</a>
                    <a href="{{ route('admin.order.email', $item->id) }}" class="rounded-full border border-zad-adminBorder px-3 py-1.5 text-xs font-medium text-[#0F172A]">Email</a>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-zad-adminBorder bg-white p-8 text-center text-sm text-[#64748B]">Không tìm thấy đơn hàng nào.</div>
        @endforelse
    </div>

    <div tabindex="0" role="region" aria-label="Bảng đơn hàng quản trị" class="hidden md:block overflow-x-auto rounded-2xl border border-zad-adminBorder bg-white shadow-[0_1px_2px_rgba(15,23,42,0.04),0_1px_12px_rgba(15,23,42,0.04)]">
        <table class="min-w-full divide-y divide-zad-adminBorder text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th scope="col" class="px-5 py-3.5">Khách hàng</th>
                    <th scope="col" class="px-5 py-3.5">Sản phẩm</th>
                    <th scope="col" class="px-5 py-3.5 text-center">SL</th>
                    <th scope="col" class="px-5 py-3.5 text-right">Thành tiền</th>
                    <th scope="col" class="px-5 py-3.5">Thanh toán</th>
                    <th scope="col" class="px-5 py-3.5">Giao hàng</th>
                    <th scope="col" class="px-5 py-3.5 text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zad-adminBorder">
                @forelse ($order as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-[#0F172A]">{{ $item->name }}</p>
                            <p class="text-xs text-[#64748B]">{{ $item->email }}</p>
                            <p class="text-xs text-[#94A3B8]">{{ $item->phone }} · {{ $item->address }}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                @if ($item->image)
                                    <img src="{{ asset('product/' . $item->image) }}" alt="{{ $item->product_title }}" loading="lazy" class="h-10 w-10 rounded-lg object-cover border border-zad-adminBorder shrink-0">
                                @endif
                                <span class="font-medium text-[#0F172A]">{{ $item->product_title }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-center font-mono tabular-nums">{{ $item->quantity }}</td>
                        <td class="px-5 py-3.5 text-right font-mono font-semibold tabular-nums whitespace-nowrap">@vnd($item->price)</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ in_array($item->payment_status, [\App\Models\Order::PAYMENT_PAID, 'Đã Thanh toán']) ? 'bg-zad-adminTealSoft text-zad-adminTealDark' : 'bg-slate-100 text-[#64748B]' }}">
                                {{ $item->payment_status }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            @if ($item->delivery_status === \App\Models\Order::STATUS_DELIVERED)
                                <span class="inline-flex rounded-full bg-[#DCFCE7] text-[#16A34A] px-2.5 py-0.5 text-xs font-semibold">{{ $item->delivery_status }}</span>
                            @elseif ($item->delivery_status === \App\Models\Order::STATUS_CANCELLED)
                                <span class="inline-flex rounded-full bg-[#FEE2E2] text-[#DC2626] px-2.5 py-0.5 text-xs font-semibold">{{ $item->delivery_status }}</span>
                            @else
                                <span class="inline-flex rounded-full bg-amber-50 text-amber-800 px-2.5 py-0.5 text-xs font-semibold">{{ $item->delivery_status }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                @if ($item->delivery_status === \App\Models\Order::STATUS_PENDING)
                                    <form action="{{ route('admin.order.delivered', $item->id) }}" method="POST"
                                          onsubmit="return confirm('Xác nhận đơn hàng đã được giao thành công?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-full bg-zad-adminTeal px-3 py-1.5 text-xs font-semibold text-white hover:bg-zad-adminTealDark">
                                            Giao hàng
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.order.pdf', $item->id) }}" class="rounded-full border border-zad-adminBorder px-3 py-1.5 text-xs font-medium text-[#0F172A] hover:border-zad-adminTeal">
                                    PDF
                                </a>
                                <a href="{{ route('admin.order.email', $item->id) }}" class="rounded-full border border-zad-adminBorder px-3 py-1.5 text-xs font-medium text-[#0F172A] hover:border-zad-adminTeal">
                                    Email
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-sm text-[#64748B]">Không tìm thấy đơn hàng nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (method_exists($order, 'links'))
        <div>{{ $order->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
