@extends('layouts.shop')

@section('title', 'Tất cả sản phẩm — The Zad')

@section('content')
<div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-10 pb-16 space-y-8">
    <div class="pt-4 space-y-5 border-b border-zad-border pb-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-[-0.02em] text-zad-ink">
                Tất cả sản phẩm. <span class="text-zad-faint">{{ $product->total() }} mẫu</span>
            </h1>
        </div>

        <nav aria-label="Lọc theo danh mục">
            <ul class="flex items-center gap-2 overflow-x-auto no-scrollbar whitespace-nowrap pb-1">
                <li class="shrink-0">
                    <a href="{{ route('products.all') }}" class="inline-block rounded-full bg-zad-ink px-4 py-2 text-xs font-semibold text-white">Tất cả</a>
                </li>
                @foreach ($categories as $cat)
                    <li class="shrink-0">
                        <a href="{{ route('products.category', $cat->id) }}" class="inline-block rounded-full border border-zad-border bg-white px-4 py-2 text-xs font-medium text-zad-muted hover:border-zad-ink hover:text-zad-ink transition-colors">
                            {{ $cat->category_name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>

    @if ($product->isEmpty())
        <div class="rounded-[22px] bg-white p-14 text-center shadow-[0_2px_12px_rgba(15,23,42,0.04)] space-y-3">
            <p class="text-base font-semibold text-zad-ink">Chưa có sản phẩm nào</p>
            <p class="text-sm text-zad-muted">Vui lòng quay lại sau khi cửa hàng cập nhật thêm mặt hàng.</p>
        </div>
    @else
        <div class="grid grid-cols-2 gap-3 sm:gap-6 lg:grid-cols-3">
            @foreach ($product as $item)
                @include('home.partials.product-card', ['item' => $item])
            @endforeach
        </div>

        <div class="pt-4">
            {{ $product->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
