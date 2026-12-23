@extends('layouts.shop')

@section('title', 'Tìm kiếm: ' . ($searchText ?: 'Sản phẩm') . ' — The Zad')

@section('content')
<div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-10 pb-16 space-y-8">
    <div class="pt-4 border-b border-zad-border pb-6">
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-[-0.02em] text-zad-ink">
            @if ($searchText !== '')
                Kết quả cho "{{ $searchText }}". <span class="text-zad-faint">{{ $product->total() }} sản phẩm</span>
            @else
                Tìm kiếm sản phẩm
            @endif
        </h1>
    </div>

    @if ($product->isEmpty())
        <div class="rounded-[22px] bg-white p-14 text-center shadow-[0_2px_12px_rgba(15,23,42,0.04)] space-y-4">
            <p class="text-base font-semibold text-zad-ink">Không tìm thấy sản phẩm nào khớp với từ khóa của bạn.</p>
            <a href="{{ route('products.all') }}" class="inline-block rounded-full bg-zad-ink px-5 py-2.5 text-sm font-semibold text-white hover:bg-zad-teal">
                Xem tất cả sản phẩm
            </a>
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
