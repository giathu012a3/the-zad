@extends('layouts.admin')

@section('title', 'Tổng quan quản trị — The Zad')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-[-0.02em] text-[#0F172A]">Tổng quan kinh doanh</h1>
            <p class="mt-1 text-sm text-[#64748B]">Theo dõi doanh thu, tình trạng đơn hàng và kho sản phẩm.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.product.create') }}" class="rounded-full bg-zad-adminTeal px-4 py-2 text-xs sm:text-sm font-semibold text-white hover:bg-zad-adminTealDark transition-colors">
                + Thêm sản phẩm
            </a>
            <a href="{{ route('admin.order.index') }}" class="rounded-full border border-zad-adminBorder bg-white px-4 py-2 text-xs sm:text-sm font-semibold text-[#0F172A] hover:border-zad-adminTeal transition-colors">
                Xử lý đơn hàng
            </a>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-zad-adminBorder bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.04),0_1px_12px_rgba(15,23,42,0.04)]">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#64748B]">Tổng doanh thu</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-zad-adminTealSoft text-zad-adminTealDark">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-2xl font-bold text-[#0F172A] tabular-nums">@vnd($total_revenue)</p>
            <p class="mt-1 text-xs text-[#64748B]">Đã loại trừ các đơn hàng hủy</p>
        </div>

        <div class="rounded-2xl border border-zad-adminBorder bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.04),0_1px_12px_rgba(15,23,42,0.04)]">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#64748B]">Đã thanh toán</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#DCFCE7] text-[#16A34A]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-2xl font-bold text-zad-adminTealDark tabular-nums">@vnd($paid_revenue)</p>
            <p class="mt-1 text-xs text-[#64748B]">Doanh thu đã xác nhận thu tiền</p>
        </div>

        <div class="rounded-2xl border border-zad-adminBorder bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.04),0_1px_12px_rgba(15,23,42,0.04)]">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#64748B]">Tổng đơn hàng</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-[#334155]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-2xl font-bold text-[#0F172A] tabular-nums">{{ number_format($total_order) }}</p>
            <p class="mt-1 text-xs text-[#64748B]">
                <span class="font-semibold text-amber-700">{{ $total_processing }} chờ</span> ·
                <span class="font-semibold text-[#16A34A]">{{ $total_delivered }} giao</span> ·
                <span class="font-semibold text-[#DC2626]">{{ $total_cancelled }} hủy</span>
            </p>
        </div>

        <div class="rounded-2xl border border-zad-adminBorder bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.04),0_1px_12px_rgba(15,23,42,0.04)]">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#64748B]">Sản phẩm &amp; Khách hàng</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-[#334155]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-2xl font-bold text-[#0F172A] tabular-nums">{{ number_format($total_product) }} <span class="text-base font-medium text-[#64748B]">SP</span> / {{ number_format($total_user) }} <span class="text-base font-medium text-[#64748B]">Khách</span></p>
            <p class="mt-1 text-xs text-[#64748B]">Mặt hàng đang bán &amp; tài khoản khách</p>
        </div>
    </div>

    @php
        $totalSafe = max(1, (int) $total_order);
        $pctDelivered = round(($total_delivered / $totalSafe) * 100);
        $pctPending = round(($total_processing / $totalSafe) * 100);
        $pctCancelled = max(0, 100 - $pctDelivered - $pctPending);
    @endphp
    <div class="rounded-2xl border border-zad-adminBorder bg-white p-6 shadow-[0_1px_2px_rgba(15,23,42,0.04),0_1px_12px_rgba(15,23,42,0.04)] space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-base font-bold text-[#0F172A]">Tỷ lệ trạng thái đơn hàng</h2>
            <div class="flex flex-wrap items-center gap-4 text-xs text-[#64748B]">
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-zad-adminTeal"></span> Đã giao ({{ $total_delivered }})</span>
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span> Đang xử lý ({{ $total_processing }})</span>
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-[#DC2626]"></span> Đã hủy ({{ $total_cancelled }})</span>
            </div>
        </div>

        <div class="h-3 w-full overflow-hidden rounded-full bg-slate-100 flex">
            @if ($total_order > 0)
                <div style="width: {{ $pctDelivered }}%" class="bg-zad-adminTeal h-full"></div>
                <div style="width: {{ $pctPending }}%" class="bg-amber-500 h-full"></div>
                <div style="width: {{ $pctCancelled }}%" class="bg-[#DC2626] h-full"></div>
            @endif
        </div>
    </div>
</div>
@endsection
