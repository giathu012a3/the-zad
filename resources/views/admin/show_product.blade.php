@extends('layouts.admin')

@section('title', 'Danh sách sản phẩm — The Zad')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">Quản lý sản phẩm</h1>
            <p class="mt-1 text-sm text-[#64748B]">Tìm kiếm, chỉnh sửa giá, tồn kho hoặc gỡ sản phẩm.</p>
        </div>
        <a href="{{ route('admin.product.create') }}" class="rounded-full bg-zad-adminTeal px-4 py-2 text-sm font-semibold text-white hover:bg-zad-adminTealDark transition-colors">
            + Thêm sản phẩm
        </a>
    </div>

    <form action="{{ route('admin.product.search') }}" method="GET" class="flex flex-wrap gap-2 max-w-xl">
        <label for="search_products" class="sr-only">Tìm kiếm sản phẩm</label>
        <input id="search_products" type="search" name="search_products" value="{{ request('search_products') }}"
               placeholder="Tìm theo tên hoặc danh mục..."
               class="flex-1 min-w-[220px] rounded-full border border-zad-adminBorder bg-white px-4 py-2 text-sm text-[#0F172A] focus:border-zad-adminTeal focus:ring-0">
        <button type="submit" class="rounded-full bg-[#0F172A] px-5 py-2 text-sm font-semibold text-white hover:bg-zad-adminTeal transition-colors">
            Tìm kiếm
        </button>
    </form>

    {{-- Mobile stacked product cards --}}
    <div class="md:hidden space-y-3">
        @forelse ($products as $product)
            <article class="rounded-2xl border border-zad-adminBorder bg-white p-4 shadow-[0_1px_8px_rgba(15,23,42,0.04)] space-y-3">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('product/' . $product->image) }}" alt="{{ $product->title }}" loading="lazy" class="h-14 w-14 rounded-xl object-cover border border-zad-adminBorder shrink-0">
                    <div class="min-w-0 flex-1">
                        <h2 class="text-sm font-bold text-[#0F172A] truncate">{{ $product->title }}</h2>
                        <p class="text-xs text-[#64748B]">{{ $product->category }}</p>
                        <p class="mt-0.5 font-mono text-xs font-semibold text-zad-adminTealDark tabular-nums">
                            @vnd($product->effectivePrice())
                            @if ($product->hasDiscount())
                                <span class="text-[#94A3B8] line-through ml-1">@vnd($product->price)</span>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-zad-adminBorder">
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $product->quantity > 0 ? 'bg-[#DCFCE7] text-[#16A34A]' : 'bg-[#FEE2E2] text-[#DC2626]' }}">
                        Tồn: {{ $product->quantity }}
                    </span>
                    <div class="inline-flex items-center gap-2">
                        <a href="{{ route('admin.product.edit', $product->id) }}" class="rounded-full border border-zad-adminBorder px-3.5 py-1.5 text-xs font-semibold text-[#0F172A]">Sửa</a>
                        <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST"
                              onsubmit="return confirm('Bạn chắc chắn muốn xóa sản phẩm này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-full border border-red-200 bg-[#FEE2E2] px-3.5 py-1.5 text-xs font-semibold text-[#DC2626]">Xóa</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-zad-adminBorder bg-white p-8 text-center text-sm text-[#64748B]">Không tìm thấy sản phẩm nào phù hợp.</div>
        @endforelse
    </div>

    <div tabindex="0" role="region" aria-label="Bảng sản phẩm quản trị" class="hidden md:block overflow-x-auto rounded-2xl border border-zad-adminBorder bg-white shadow-[0_1px_2px_rgba(15,23,42,0.04),0_1px_12px_rgba(15,23,42,0.04)]">
        <table class="min-w-full divide-y divide-zad-adminBorder text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th scope="col" class="px-5 py-3.5">Sản phẩm</th>
                    <th scope="col" class="px-5 py-3.5">Danh mục</th>
                    <th scope="col" class="px-5 py-3.5 text-center">Tồn kho</th>
                    <th scope="col" class="px-5 py-3.5 text-right">Giá gốc</th>
                    <th scope="col" class="px-5 py-3.5 text-right">Khuyến mãi</th>
                    <th scope="col" class="px-5 py-3.5 text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zad-adminBorder">
                @forelse ($products as $product)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('product/' . $product->image) }}" alt="{{ $product->title }}" loading="lazy" class="h-12 w-12 rounded-xl object-cover border border-zad-adminBorder shrink-0">
                                <span class="font-semibold text-[#0F172A]">{{ $product->title }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-[#334155]">{{ $product->category }}</td>
                        <td class="px-5 py-3.5 text-center font-mono tabular-nums">
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $product->quantity > 0 ? 'bg-[#DCFCE7] text-[#16A34A]' : 'bg-[#FEE2E2] text-[#DC2626]' }}">
                                {{ $product->quantity }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right font-mono tabular-nums whitespace-nowrap">@vnd($product->price)</td>
                        <td class="px-5 py-3.5 text-right font-mono tabular-nums whitespace-nowrap">
                            @if ($product->hasDiscount())
                                <span class="font-semibold text-zad-adminTealDark">@vnd($product->discount_price)</span>
                            @else
                                <span class="text-xs text-[#94A3B8]">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.product.edit', $product->id) }}" class="rounded-full border border-zad-adminBorder px-3.5 py-1.5 text-xs font-semibold text-[#0F172A] hover:border-zad-adminTeal hover:text-zad-adminTealDark">
                                    Sửa
                                </a>
                                <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST"
                                      onsubmit="return confirm('Bạn chắc chắn muốn xóa sản phẩm này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full border border-red-200 bg-[#FEE2E2] px-3.5 py-1.5 text-xs font-semibold text-[#DC2626] hover:bg-red-200/70">
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-sm text-[#64748B]">Không tìm thấy sản phẩm nào phù hợp.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (method_exists($products, 'links'))
        <div>{{ $products->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
