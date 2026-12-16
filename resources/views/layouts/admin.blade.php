<!DOCTYPE html>
<html lang="vi">
<head>
    <x-head-meta :title="trim($__env->yieldContent('title')) ?: 'Quản trị — ' . config('brand.name')" />
</head>
<body x-data="{ sidebarOpen: false }"
      @keydown.escape.window="sidebarOpen = false"
      class="min-h-screen bg-zad-adminBg text-[#0F172A] font-sans antialiased">
    <a href="#admin-main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-zad-adminTeal focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Chuyển đến nội dung quản trị
    </a>

    <div class="min-h-screen flex">
        <div x-show="sidebarOpen" x-transition.opacity style="display: none;" @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-xs lg:hidden"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 z-50 w-64 shrink-0 border-r border-zad-adminBorder bg-white flex flex-col transition-transform duration-200 lg:static">
            <div class="flex h-16 items-center justify-between border-b border-zad-adminBorder px-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-[10px] border border-zad-adminBorder bg-white p-1 shadow-[0_2px_6px_rgba(15,23,42,0.06)]">
                        <x-application-mark class="h-full w-full" />
                    </span>
                    <div>
                        <span class="block text-sm font-extrabold tracking-tight text-[#0F172A] leading-tight">{{ config('brand.wordmark') }}</span>
                        <span class="block text-[11px] font-medium text-[#64748B]">{{ config('brand.admin_label') }}</span>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" aria-label="Đóng thanh điều hướng"
                        class="lg:hidden rounded-lg p-1.5 text-[#64748B] hover:bg-slate-100">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                    </svg>
                </button>
            </div>

            <nav aria-label="Điều hướng quản trị" class="flex-1 overflow-y-auto p-3.5 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 rounded-[10px] px-3 py-2.5 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-zad-adminTealSoft text-zad-adminTealDark font-semibold' : 'text-[#334155] hover:bg-slate-100' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1.5" />
                        <rect x="14" y="3" width="7" height="7" rx="1.5" />
                        <rect x="3" y="14" width="7" height="7" rx="1.5" />
                        <rect x="14" y="14" width="7" height="7" rx="1.5" />
                    </svg>
                    <span>Tổng quan</span>
                </a>

                <a href="{{ route('admin.order.index') }}"
                   class="flex items-center gap-3 rounded-[10px] px-3 py-2.5 transition-colors {{ request()->routeIs('admin.order.*') ? 'bg-zad-adminTealSoft text-zad-adminTealDark font-semibold' : 'text-[#334155] hover:bg-slate-100' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <span>Đơn hàng</span>
                </a>

                <a href="{{ route('admin.product.index') }}"
                   class="flex items-center gap-3 rounded-[10px] px-3 py-2.5 transition-colors {{ request()->routeIs('admin.product.index', 'admin.product.search', 'admin.product.edit') ? 'bg-zad-adminTealSoft text-zad-adminTealDark font-semibold' : 'text-[#334155] hover:bg-slate-100' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <span>Sản phẩm</span>
                </a>

                <a href="{{ route('admin.product.create') }}"
                   class="flex items-center gap-3 rounded-[10px] px-3 py-2.5 transition-colors {{ request()->routeIs('admin.product.create') ? 'bg-zad-adminTealSoft text-zad-adminTealDark font-semibold' : 'text-[#334155] hover:bg-slate-100' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Thêm sản phẩm</span>
                </a>

                <a href="{{ route('admin.category.index') }}"
                   class="flex items-center gap-3 rounded-[10px] px-3 py-2.5 transition-colors {{ request()->routeIs('admin.category.*') ? 'bg-zad-adminTealSoft text-zad-adminTealDark font-semibold' : 'text-[#334155] hover:bg-slate-100' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span>Danh mục</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 rounded-[10px] px-3 py-2.5 transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-zad-adminTealSoft text-zad-adminTealDark font-semibold' : 'text-[#334155] hover:bg-slate-100' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Tài khoản</span>
                </a>

                <a href="{{ route('admin.comments.index') }}"
                   class="flex items-center gap-3 rounded-[10px] px-3 py-2.5 transition-colors {{ request()->routeIs('admin.comments.index', 'admin.comment.search') ? 'bg-zad-adminTealSoft text-zad-adminTealDark font-semibold' : 'text-[#334155] hover:bg-slate-100' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <span>Bình luận trang</span>
                </a>

                <a href="{{ route('admin.comments.product.index') }}"
                   class="flex items-center gap-3 rounded-[10px] px-3 py-2.5 transition-colors {{ request()->routeIs('admin.comments.product.index', 'admin.comment.product.search') ? 'bg-zad-adminTealSoft text-zad-adminTealDark font-semibold' : 'text-[#334155] hover:bg-slate-100' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                    </svg>
                    <span>Đánh giá SP</span>
                </a>
            </nav>

            <div class="border-t border-zad-adminBorder p-3.5">
                <a href="{{ route('home') }}"
                   class="flex items-center justify-center gap-2 rounded-[10px] border border-zad-adminBorder bg-zad-adminBg px-3 py-2.5 text-xs font-semibold text-[#334155] hover:border-zad-adminTeal hover:text-zad-adminTealDark transition-colors">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span>Xem cửa hàng</span>
                </a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 overflow-x-clip">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-zad-adminBorder bg-white/95 backdrop-blur-md px-4 sm:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" aria-label="Mở menu quản trị"
                            class="lg:hidden rounded-lg border border-zad-adminBorder p-2 text-[#334155] hover:bg-slate-100">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <span class="text-sm font-semibold text-[#64748B] hidden sm:inline">Quản lý cửa hàng The Zad</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-zad-adminTealLight border border-zad-adminBorder text-xs font-bold text-[#115E59]">
                            {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <span class="hidden sm:inline text-sm font-semibold text-[#0F172A]">{{ Auth::user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full border border-zad-adminBorder bg-white px-3.5 py-1.5 text-xs font-semibold text-[#DC2626] hover:bg-[#FEE2E2] transition-colors">
                            Đăng xuất
                        </button>
                    </form>
                </div>
            </header>

            <main id="admin-main" tabindex="-1" class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 space-y-6">
                @if (session()->has('message'))
                    <div role="status" class="rounded-xl border border-teal-200 bg-zad-adminTealSoft px-4 py-3 text-sm font-medium text-zad-adminTealDark">
                        {{ session('message') }}
                    </div>
                @endif

                @if (session()->has('error'))
                    <div role="alert" class="rounded-xl border border-red-200 bg-[#FEE2E2] px-4 py-3 text-sm font-medium text-[#DC2626]">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="rounded-xl border border-red-200 bg-[#FEE2E2] px-4 py-3 text-sm text-[#DC2626]">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
