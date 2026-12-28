@extends('layouts.admin')

@section('title', 'Gửi email đơn hàng — The Zad')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">Gửi email thông báo đơn hàng</h1>
        <p class="mt-1 text-sm text-[#64748B]">Soạn thông báo gửi tới khách hàng <span class="font-semibold text-[#0F172A]">{{ $order->name }}</span> ({{ $order->email }}).</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-12 items-start">
        <div class="lg:col-span-8 rounded-2xl border border-zad-adminBorder bg-white p-6 sm:p-8 shadow-[0_1px_2px_rgba(15,23,42,0.04),0_1px_12px_rgba(15,23,42,0.04)]">
            <form action="{{ route('admin.order.email.send', $order->id) }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="greeting" class="block text-sm font-semibold text-[#0F172A] mb-1">Lời chào</label>
                    <input id="greeting" type="text" name="greeting" value="{{ old('greeting', 'Xin chào ' . $order->name . ',') }}" required
                           class="w-full rounded-xl border border-zad-adminBorder bg-zad-adminBg px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-zad-adminTeal focus:bg-white focus:ring-0">
                </div>

                <div>
                    <label for="firstline" class="block text-sm font-semibold text-[#0F172A] mb-1">Dòng mở đầu</label>
                    <input id="firstline" type="text" name="firstline" value="{{ old('firstline', 'Cập nhật trạng thái đơn hàng #' . $order->id . ' tại The Zad') }}" required
                           class="w-full rounded-xl border border-zad-adminBorder bg-zad-adminBg px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-zad-adminTeal focus:bg-white focus:ring-0">
                </div>

                <div>
                    <label for="body" class="block text-sm font-semibold text-[#0F172A] mb-1">Nội dung chính</label>
                    <textarea id="body" name="body" rows="4" required
                              class="w-full rounded-xl border border-zad-adminBorder bg-zad-adminBg px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-zad-adminTeal focus:bg-white focus:ring-0">{{ old('body') }}</textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="button" class="block text-sm font-semibold text-[#0F172A] mb-1">Nhãn nút bấm (tùy chọn)</label>
                        <input id="button" type="text" name="button" value="{{ old('button') }}" placeholder="Xem đơn hàng"
                               class="w-full rounded-xl border border-zad-adminBorder bg-zad-adminBg px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-zad-adminTeal focus:bg-white focus:ring-0">
                    </div>

                    <div>
                        <label for="url" class="block text-sm font-semibold text-[#0F172A] mb-1">Đường dẫn (http/https)</label>
                        <input id="url" type="url" name="url" value="{{ old('url') }}" placeholder="https://..."
                               class="w-full rounded-xl border border-zad-adminBorder bg-zad-adminBg px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-zad-adminTeal focus:bg-white focus:ring-0">
                    </div>
                </div>

                <div>
                    <label for="lastline" class="block text-sm font-semibold text-[#0F172A] mb-1">Lời kết (tùy chọn)</label>
                    <input id="lastline" type="text" name="lastline" value="{{ old('lastline', 'Trân trọng, Đội ngũ The Zad') }}"
                           class="w-full rounded-xl border border-zad-adminBorder bg-zad-adminBg px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-zad-adminTeal focus:bg-white focus:ring-0">
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <button type="submit" class="rounded-full bg-zad-adminTeal px-6 py-2.5 text-sm font-semibold text-white hover:bg-zad-adminTealDark transition-colors">
                        Gửi email
                    </button>
                    <a href="{{ route('admin.order.index') }}" class="rounded-full border border-zad-adminBorder px-5 py-2.5 text-sm font-medium text-[#64748B] hover:text-[#0F172A]">
                        Quay lại
                    </a>
                </div>
            </form>
        </div>

        <aside class="lg:col-span-4 rounded-2xl border border-zad-adminBorder bg-white p-6 shadow-[0_1px_2px_rgba(15,23,42,0.04),0_1px_12px_rgba(15,23,42,0.04)] space-y-4">
            <h2 class="text-base font-bold text-[#0F172A]">Thông tin đơn hàng #{{ $order->id }}</h2>

            <div class="space-y-2.5 border-t border-zad-adminBorder pt-3 text-sm">
                <p><span class="text-[#64748B]">Khách hàng:</span> <span class="font-semibold text-[#0F172A]">{{ $order->name }}</span></p>
                <p><span class="text-[#64748B]">Email:</span> <span class="text-[#0F172A]">{{ $order->email }}</span></p>
                <p><span class="text-[#64748B]">Điện thoại:</span> <span class="font-mono text-[#0F172A]">{{ $order->phone }}</span></p>
            </div>

            <div class="space-y-2 border-t border-zad-adminBorder pt-3 text-sm">
                <p class="font-semibold text-[#0F172A]">{{ $order->product_title }}</p>
                <div class="flex items-center justify-between text-xs text-[#64748B]">
                    <span>Số lượng: {{ $order->quantity }}</span>
                    <span class="font-mono text-sm font-bold text-[#0F172A] tabular-nums">@vnd($order->price)</span>
                </div>
            </div>

            <div class="flex flex-wrap gap-2 border-t border-zad-adminBorder pt-3">
                <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-[#334155]">{{ $order->payment_status }}</span>
                <span class="inline-flex rounded-full bg-zad-adminTealSoft px-3 py-1 text-xs font-semibold text-zad-adminTealDark">{{ $order->delivery_status }}</span>
            </div>
        </aside>
    </div>
</div>
@endsection
