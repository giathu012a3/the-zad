@extends('layouts.admin')

@section('title', 'Thêm sản phẩm — The Zad')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">Thêm sản phẩm mới</h1>
        <p class="mt-1 text-sm text-[#64748B]">Nhập thông tin chi tiết, giá bán niêm yết (VNĐ) và ảnh hiển thị sản phẩm.</p>
    </div>

    <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data"
          x-data="{ previewUrl: null }"
          class="grid gap-6 lg:grid-cols-12 items-start">
        @csrf

        <div class="lg:col-span-8 rounded-2xl border border-zad-adminBorder bg-white p-6 sm:p-8 shadow-[0_1px_2px_rgba(15,23,42,0.04),0_1px_12px_rgba(15,23,42,0.04)] space-y-5">
            <h2 class="text-base font-bold text-[#0F172A]">Thông tin sản phẩm</h2>

            <div>
                <label for="title" class="block text-sm font-semibold text-[#0F172A] mb-1">Tên sản phẩm</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required
                       placeholder="Ví dụ: Áo Khoác Linen Minimal The Zad"
                       class="w-full rounded-xl border border-zad-adminBorder bg-zad-adminBg px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-zad-adminTeal focus:bg-white focus:ring-0">
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-[#0F172A] mb-1">Mô tả sản phẩm</label>
                <textarea id="description" name="description" rows="5" required
                          placeholder="Chất liệu, kích thước, hướng dẫn bảo quản..."
                          class="w-full rounded-xl border border-zad-adminBorder bg-zad-adminBg px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-zad-adminTeal focus:bg-white focus:ring-0">{{ old('description') }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="price" class="block text-sm font-semibold text-[#0F172A] mb-1">Giá gốc (VNĐ)</label>
                    <input id="price" type="number" min="0" name="price" value="{{ old('price') }}" required
                           placeholder="890000"
                           class="w-full rounded-xl border border-zad-adminBorder bg-zad-adminBg px-3.5 py-2.5 font-mono text-sm text-[#0F172A] focus:border-zad-adminTeal focus:bg-white focus:ring-0">
                </div>

                <div>
                    <label for="dis_price" class="block text-sm font-semibold text-[#0F172A] mb-1">Giá khuyến mãi (VNĐ)</label>
                    <input id="dis_price" type="number" min="0" name="dis_price" value="{{ old('dis_price') }}"
                           placeholder="Nhỏ hơn hoặc bằng giá gốc"
                           class="w-full rounded-xl border border-zad-adminBorder bg-zad-adminBg px-3.5 py-2.5 font-mono text-sm text-[#0F172A] focus:border-zad-adminTeal focus:bg-white focus:ring-0">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="quantity" class="block text-sm font-semibold text-[#0F172A] mb-1">Số lượng tồn kho</label>
                    <input id="quantity" type="number" min="0" name="quantity" value="{{ old('quantity', 1) }}" required
                           class="w-full rounded-xl border border-zad-adminBorder bg-zad-adminBg px-3.5 py-2.5 font-mono text-sm text-[#0F172A] focus:border-zad-adminTeal focus:bg-white focus:ring-0">
                </div>

                <div>
                    <label for="category" class="block text-sm font-semibold text-[#0F172A] mb-1">Danh mục</label>
                    <select id="category" name="category" required
                            class="w-full rounded-xl border border-zad-adminBorder bg-zad-adminBg px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-zad-adminTeal focus:bg-white focus:ring-0">
                        <option value="">-- Chọn danh mục --</option>
                        @foreach ($category as $item)
                            <option value="{{ $item->category_name }}" {{ old('category') === $item->category_name ? 'selected' : '' }}>
                                {{ $item->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <aside class="lg:col-span-4 rounded-2xl border border-zad-adminBorder bg-white p-6 shadow-[0_1px_2px_rgba(15,23,42,0.04),0_1px_12px_rgba(15,23,42,0.04)] space-y-5">
            <div>
                <h2 class="text-base font-bold text-[#0F172A]">Ảnh sản phẩm &amp; Lưu</h2>
                <p class="mt-1 text-xs text-[#64748B]">JPG, PNG, GIF hoặc WEBP (tối đa 2MB).</p>
            </div>

            <div class="aspect-square overflow-hidden rounded-2xl border border-dashed border-zad-adminBorder bg-zad-adminBg flex items-center justify-center">
                <template x-if="previewUrl">
                    <img :src="previewUrl" alt="Xem trước ảnh sản phẩm" class="h-full w-full object-cover">
                </template>
                <div x-show="!previewUrl" class="px-6 text-center space-y-2 text-[#64748B]">
                    <svg class="mx-auto h-9 w-9 text-[#94A3B8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="16" rx="3" />
                        <circle cx="8.5" cy="9.5" r="1.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 16l-5-5-4 4-2.5-2.5L3 19" />
                    </svg>
                    <p class="text-xs font-medium">Chọn ảnh để xem trước tại đây</p>
                </div>
            </div>

            <div>
                <label for="image" class="sr-only">Chọn tệp ảnh sản phẩm</label>
                <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" required
                       @change="const f = $event.target.files[0]; if (f) { previewUrl = URL.createObjectURL(f); }"
                       class="block w-full text-xs text-[#64748B] file:mr-3 file:rounded-full file:border-0 file:bg-zad-adminTealSoft file:px-4 file:py-2 file:text-xs file:font-semibold file:text-zad-adminTealDark hover:file:bg-zad-adminTealLight">
            </div>

            <div class="pt-2 space-y-2.5">
                <button type="submit" class="w-full rounded-full bg-zad-adminTeal px-6 py-2.5 text-sm font-semibold text-white hover:bg-zad-adminTealDark transition-colors">
                    Lưu sản phẩm
                </button>
                <a href="{{ route('admin.product.index') }}" class="block w-full rounded-full border border-zad-adminBorder px-5 py-2.5 text-center text-sm font-medium text-[#64748B] hover:text-[#0F172A] transition-colors">
                    Danh sách sản phẩm
                </a>
            </div>
        </aside>
    </form>
</div>
@endsection
