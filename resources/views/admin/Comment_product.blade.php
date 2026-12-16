@extends('layouts.admin')

@section('title', 'Bình luận sản phẩm — The Zad')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">Đánh giá theo sản phẩm</h1>
        <p class="mt-1 text-sm text-[#64748B]">Quản lý đánh giá và phản hồi của khách hàng trên từng sản phẩm.</p>
    </div>

    <form action="{{ route('admin.comment.product.search') }}" method="GET" class="flex flex-wrap gap-2 max-w-xl">
        <label for="search_comment_product" class="sr-only">Tìm kiếm bình luận sản phẩm</label>
        <input id="search_comment_product" type="search" name="search_comment_product" value="{{ request('search_comment_product') }}"
               placeholder="Tìm theo tên người gửi, sản phẩm hoặc nội dung..."
               class="flex-1 min-w-[220px] rounded-full border border-zad-adminBorder bg-white px-4 py-2 text-sm text-[#0F172A] focus:border-zad-adminTeal focus:ring-0">
        <button type="submit" class="rounded-full bg-[#0F172A] px-5 py-2 text-sm font-semibold text-white hover:bg-zad-adminTeal transition-colors">
            Tìm kiếm
        </button>
    </form>

    <div tabindex="0" role="region" aria-label="Bảng bình luận sản phẩm" class="overflow-x-auto rounded-2xl border border-zad-adminBorder bg-white shadow-[0_1px_2px_rgba(15,23,42,0.04),0_1px_12px_rgba(15,23,42,0.04)]">
        <table class="min-w-full divide-y divide-zad-adminBorder text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th scope="col" class="px-5 py-3.5">Người gửi</th>
                    <th scope="col" class="px-5 py-3.5">Sản phẩm</th>
                    <th scope="col" class="px-5 py-3.5">Nội dung</th>
                    <th scope="col" class="px-5 py-3.5">Thời gian</th>
                    <th scope="col" class="px-5 py-3.5 text-right">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zad-adminBorder">
                @forelse ($comment as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-5 py-3.5 font-semibold text-[#0F172A]">{{ $item->name }}</td>
                        <td class="px-5 py-3.5 text-zad-adminTealDark font-semibold">{{ $item->product->title ?? 'Sản phẩm #' . $item->product_id }}</td>
                        <td class="px-5 py-3.5 text-[#334155]">{{ $item->comments }}</td>
                        <td class="px-5 py-3.5 text-xs text-[#64748B] whitespace-nowrap">{{ optional($item->created_at)->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <form action="{{ route('admin.comment.product.destroy', $item->id) }}" method="POST"
                                  onsubmit="return confirm('Bạn chắc chắn muốn xóa bình luận này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-full border border-red-200 bg-[#FEE2E2] px-3.5 py-1.5 text-xs font-semibold text-[#DC2626] hover:bg-red-200/70">
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-sm text-[#64748B]">Không tìm thấy bình luận sản phẩm nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (method_exists($comment, 'links'))
        <div>{{ $comment->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
