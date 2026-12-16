@extends('layouts.admin')

@section('title', 'Quản lý danh mục — The Zad')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">Danh mục sản phẩm</h1>
        <p class="mt-1 text-sm text-[#64748B]">Quản lý các nhóm sản phẩm hiển thị trên thanh điều hướng và bộ lọc cửa hàng.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-12 items-start">
        <div class="lg:col-span-4 rounded-2xl border border-zad-adminBorder bg-white p-5 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.04),0_1px_12px_rgba(15,23,42,0.04)] space-y-4">
            <div>
                <h2 class="text-base font-bold text-[#0F172A]">Thêm danh mục mới</h2>
                <p class="mt-1 text-xs text-[#64748B]">Danh mục mới sẽ xuất hiện ngay trong menu mua sắm.</p>
            </div>

            <form action="{{ route('admin.category.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label for="category-name" class="block text-xs font-semibold text-[#334155] mb-1.5">Tên danh mục</label>
                    <input id="category-name" type="text" name="category" value="{{ old('category') }}" required
                           placeholder="Ví dụ: Phụ kiện bàn làm việc"
                           class="w-full rounded-xl border border-zad-adminBorder bg-zad-adminBg px-4 py-2.5 text-sm text-[#0F172A] focus:border-zad-adminTeal focus:bg-white focus:ring-0">
                </div>
                <button type="submit" class="w-full rounded-full bg-zad-adminTeal px-6 py-2.5 text-sm font-semibold text-white hover:bg-zad-adminTealDark transition-colors">
                    Thêm danh mục
                </button>
            </form>
        </div>

        <div tabindex="0" role="region" aria-label="Bảng danh sách danh mục" class="lg:col-span-8 overflow-x-auto rounded-2xl border border-zad-adminBorder bg-white shadow-[0_1px_2px_rgba(15,23,42,0.04),0_1px_12px_rgba(15,23,42,0.04)]">
            <div class="flex items-center justify-between border-b border-zad-adminBorder px-5 py-4">
                <h2 class="text-base font-bold text-[#0F172A]">Danh sách danh mục</h2>
                <span class="rounded-full bg-slate-100 px-3 py-1 font-mono text-xs font-semibold text-[#334155] tabular-nums">
                    {{ $data->count() }} danh mục
                </span>
            </div>

            <table class="min-w-full divide-y divide-zad-adminBorder text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-[#64748B]">
                    <tr>
                        <th scope="col" class="px-5 py-3.5">Tên danh mục</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zad-adminBorder">
                    @forelse ($data as $category)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-5 py-3.5 font-semibold text-[#0F172A]">{{ $category->category_name }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <form action="{{ route('admin.category.destroy', $category->id) }}" method="POST"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa danh mục {{ $category->category_name }}?')">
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
                            <td colspan="2" class="px-5 py-8 text-center text-sm text-[#64748B]">Chưa có danh mục nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
