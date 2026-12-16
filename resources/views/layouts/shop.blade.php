<!DOCTYPE html>
<html lang="vi">
<head>
    <x-head-meta :title="trim($__env->yieldContent('title')) ?: config('brand.name') . ' — Cửa hàng chọn lọc'" />
</head>
<body x-data="{ mobileMenu: false, catOpen: false, userOpen: false }"
      @keydown.escape.window="mobileMenu = false; catOpen = false; userOpen = false"
      class="min-h-screen flex flex-col bg-zad-bg text-zad-ink font-sans antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-zad-ink focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Chuyển đến nội dung chính
    </a>

    <header class="sticky top-0 z-40 border-b border-black/[0.06] bg-white/85 backdrop-blur-md">
        <div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-10">
            <div class="flex h-[68px] items-center justify-between gap-4">
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="flex items-center shrink-0">
                        <x-application-logo mark-class="h-9 w-9 shrink-0" text-class="text-lg font-extrabold tracking-[-0.03em] text-zad-ink" />
                    </a>

                    <nav aria-label="Điều hướng chính" class="hidden lg:flex items-center gap-7 text-sm font-medium">
                        <a href="{{ route('home') }}" class="transition-colors {{ request()->routeIs('home') ? 'text-zad-ink font-semibold' : 'text-zad-muted hover:text-zad-ink' }}">
                            Trang chủ
                        </a>
                        <a href="{{ route('products.all') }}" class="transition-colors {{ request()->routeIs('products.all') ? 'text-zad-ink font-semibold' : 'text-zad-muted hover:text-zad-ink' }}">
                            Sản phẩm
                        </a>

                        <div class="relative" @click.outside="catOpen = false">
                            <button type="button" @click="catOpen = !catOpen" :aria-expanded="catOpen.toString()"
                                    class="inline-flex items-center gap-1 text-zad-muted hover:text-zad-ink transition-colors">
                                <span>Danh mục</span>
                                <svg class="h-4 w-4 transition-transform duration-150" :class="catOpen ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="catOpen" x-transition style="display: none;"
                                 class="absolute left-0 mt-3 w-56 rounded-2xl border border-zad-border bg-white p-2 shadow-[0_12px_32px_rgba(17,17,19,0.08)]">
                                @forelse ($navCategories as $cat)
                                    <a href="{{ route('products.category', $cat->id) }}"
                                       class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm text-zad-ink hover:bg-zad-frame hover:text-zad-teal transition-colors">
                                        <span>{{ $cat->category_name }}</span>
                                        <svg class="h-3.5 w-3.5 text-zad-faint" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                @empty
                                    <span class="block px-3 py-2 text-xs text-zad-faint">Chưa có danh mục</span>
                                @endforelse
                            </div>
                        </div>

                        @auth
                            <a href="{{ route('order.show') }}" class="transition-colors {{ request()->routeIs('order.show') ? 'text-zad-ink font-semibold' : 'text-zad-muted hover:text-zad-ink' }}">
                                Đơn hàng
                            </a>
                        @endauth
                    </nav>
                </div>

                <div class="flex items-center gap-2.5 sm:gap-3">
                    <form action="{{ route('products.search') }}" method="GET" class="hidden md:flex items-center">
                        <label for="header-search" class="sr-only">Tìm kiếm sản phẩm</label>
                        <div class="relative w-56 lg:w-64">
                            <input id="header-search" type="search" name="search" value="{{ request('search') }}"
                                   placeholder="Tìm kiếm sản phẩm..."
                                   class="w-full rounded-full border border-zad-border bg-zad-frame/80 py-2 pl-4 pr-10 text-sm text-zad-ink placeholder:text-zad-faint focus:border-zad-teal focus:bg-white focus:ring-0">
                            <button type="submit" aria-label="Tìm kiếm" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-zad-muted hover:text-zad-ink">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="11" cy="11" r="7" />
                                    <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                                </svg>
                            </button>
                        </div>
                    </form>

                    <a href="{{ route('cart.show') }}" class="inline-flex items-center gap-2 rounded-full border border-zad-border bg-white px-3.5 py-2 text-sm font-medium text-zad-ink whitespace-nowrap shrink-0 hover:border-zad-ink transition-colors">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6h13M9 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                        </svg>
                        <span class="hidden sm:inline">Giỏ hàng</span>
                        <span data-cart-badge class="inline-flex min-w-[1.25rem] items-center justify-center rounded-full bg-zad-teal px-1.5 py-0.5 font-mono text-[11px] font-semibold text-white tabular-nums transition-transform duration-200 {{ $cartCount > 0 ? '' : 'hidden' }}">
                            {{ $cartCount }}
                        </span>
                    </a>

                    @auth
                        <div class="relative hidden sm:block" @click.outside="userOpen = false">
                            <button type="button" @click="userOpen = !userOpen" :aria-expanded="userOpen.toString()"
                                    class="inline-flex items-center gap-2 rounded-full border border-zad-border bg-white pl-2 pr-3.5 py-1.5 text-sm font-medium text-zad-ink hover:border-zad-ink transition-colors">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-zad-tealSoft text-[11px] font-bold text-zad-teal">
                                    {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                <span class="max-w-[110px] truncate">{{ Auth::user()->name }}</span>
                                <svg class="h-3.5 w-3.5 text-zad-faint" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="userOpen" x-transition style="display: none;"
                                 class="absolute right-0 mt-2 w-56 rounded-2xl border border-zad-border bg-white p-2 shadow-[0_12px_32px_rgba(17,17,19,0.08)]">
                                @if (Auth::user()->usertype == '1')
                                    <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold text-zad-teal bg-zad-tealSoft/60 hover:bg-zad-tealSoft mb-1">
                                        Bảng quản trị Admin
                                    </a>
                                @endif
                                <a href="{{ route('profile.show') }}" class="block rounded-xl px-3.5 py-2 text-sm text-zad-ink hover:bg-zad-frame">
                                    Hồ sơ tài khoản
                                </a>
                                <a href="{{ route('order.show') }}" class="block rounded-xl px-3.5 py-2 text-sm text-zad-ink hover:bg-zad-frame">
                                    Đơn hàng của tôi
                                </a>
                                <div class="my-1.5 border-t border-zad-border"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full rounded-xl px-3.5 py-2 text-left text-sm font-medium text-zad-accent hover:bg-zad-accentSoft">
                                        Đăng xuất
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="hidden sm:flex items-center gap-2 shrink-0">
                            <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-medium text-zad-ink whitespace-nowrap hover:bg-zad-frame transition-colors">
                                Đăng nhập
                            </a>
                            <a href="{{ route('register') }}" class="rounded-full bg-zad-ink px-4 py-2 text-sm font-semibold text-white whitespace-nowrap hover:bg-zad-teal transition-colors">
                                Đăng ký
                            </a>
                        </div>
                    @endauth

                    <button type="button" @click="mobileMenu = true" :aria-expanded="mobileMenu.toString()" aria-controls="mobile-drawer" aria-label="Mở menu điều hướng"
                            class="inline-flex lg:hidden items-center justify-center rounded-full border border-zad-border bg-white p-2.5 text-zad-ink hover:bg-zad-frame">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Always-visible compact Mobile Search Bar (< md) --}}
        <div class="md:hidden border-t border-black/[0.05] bg-white/95 px-4 py-2.5">
            <form action="{{ route('products.search') }}" method="GET">
                <label for="mobile-top-search" class="sr-only">Tìm kiếm sản phẩm</label>
                <div class="relative">
                    <input id="mobile-top-search" type="search" name="search" value="{{ request('search') }}"
                           placeholder="Tìm sản phẩm hoặc danh mục..."
                           class="w-full rounded-full border border-zad-border bg-zad-frame/80 py-2 pl-4 pr-11 text-sm text-zad-ink placeholder:text-zad-faint focus:border-zad-teal focus:bg-white focus:ring-0">
                    <button type="submit" aria-label="Tìm kiếm" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-zad-muted hover:text-zad-ink">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>

    </header>

    {{-- Mobile drawer placed outside backdrop-blur header so position:fixed spans the full viewport --}}
    <div x-show="mobileMenu" x-transition.opacity style="display: none;" @click="mobileMenu = false" class="fixed inset-0 z-[60] bg-black/40 backdrop-blur-xs lg:hidden"></div>
    <aside id="mobile-drawer" x-show="mobileMenu" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" style="display: none;"
           class="fixed inset-y-0 left-0 z-[70] w-72 overflow-y-auto bg-white p-6 shadow-2xl flex flex-col justify-between gap-6 lg:hidden">
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <x-application-logo mark-class="h-7 w-7 shrink-0" text-class="text-base font-extrabold tracking-[-0.03em] text-zad-ink" />
                    <button type="button" @click="mobileMenu = false" aria-label="Đóng menu" class="rounded-full p-2 text-zad-muted hover:bg-zad-frame">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('products.search') }}" method="GET">
                    <label for="mobile-search" class="sr-only">Tìm kiếm sản phẩm</label>
                    <div class="flex gap-2">
                        <input id="mobile-search" type="search" name="search" value="{{ request('search') }}"
                               placeholder="Tìm kiếm..."
                               class="w-full rounded-full border border-zad-border bg-zad-frame px-4 py-2 text-sm text-zad-ink focus:border-zad-teal focus:bg-white focus:ring-0">
                        <button type="submit" class="rounded-full bg-zad-ink px-4 py-2 text-xs font-semibold text-white">Tìm</button>
                    </div>
                </form>

                <nav aria-label="Điều hướng di động" class="grid gap-1 text-sm font-medium">
                    <a href="{{ route('home') }}" class="rounded-xl px-3.5 py-2.5 hover:bg-zad-frame">Trang chủ</a>
                    <a href="{{ route('products.all') }}" class="rounded-xl px-3.5 py-2.5 hover:bg-zad-frame">Tất cả sản phẩm</a>
                    @foreach ($navCategories as $cat)
                        <a href="{{ route('products.category', $cat->id) }}" class="rounded-xl px-3.5 py-2 pl-6 text-zad-muted hover:bg-zad-frame">
                            {{ $cat->category_name }}
                        </a>
                    @endforeach
                    @auth
                        <a href="{{ route('order.show') }}" class="rounded-xl px-3.5 py-2.5 hover:bg-zad-frame">Đơn hàng của tôi</a>
                        <a href="{{ route('profile.show') }}" class="rounded-xl px-3.5 py-2.5 hover:bg-zad-frame">Hồ sơ</a>
                        @if (Auth::user()->usertype == '1')
                            <a href="{{ route('admin.dashboard') }}" class="rounded-xl px-3.5 py-2.5 font-semibold text-zad-teal bg-zad-tealSoft">Bảng quản trị Admin</a>
                        @endif
                    @endauth
                </nav>
            </div>

            <div class="border-t border-zad-border pt-4">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-full border border-zad-border py-2.5 text-sm font-semibold text-zad-accent hover:bg-zad-accentSoft">
                            Đăng xuất
                        </button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('login') }}" class="rounded-full border border-zad-border py-2.5 text-center text-sm font-medium">Đăng nhập</a>
                        <a href="{{ route('register') }}" class="rounded-full bg-zad-ink py-2.5 text-center text-sm font-semibold text-white">Đăng ký</a>
                    </div>
                @endauth
            </div>
    </aside>

    <main id="main-content" tabindex="-1" class="flex-1 min-w-0 overflow-x-clip">
        <div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-10 pt-5">
            @if (session()->has('message'))
                <div role="status" class="mb-5 flex items-center gap-3 rounded-2xl border border-zad-tealBorder bg-zad-tealSoft px-4 py-3 text-sm font-medium text-zad-teal">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('message') }}</span>
                </div>
            @endif

            @if (session()->has('success'))
                <div role="status" class="mb-5 flex items-center gap-3 rounded-2xl border border-zad-tealBorder bg-zad-tealSoft px-4 py-3 text-sm font-medium text-zad-teal">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session()->has('error'))
                <div role="alert" class="mb-5 rounded-2xl border border-red-200 bg-zad-accentSoft px-4 py-3 text-sm font-medium text-zad-accent">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-2xl border border-red-200 bg-zad-accentSoft px-4 py-3 text-sm text-zad-accent">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="mt-20 border-t border-zad-border bg-white pb-20 lg:pb-0">
        <div class="mx-auto max-w-[1400px] px-4 py-14 sm:px-6 lg:px-10">
            <div class="grid gap-10 md:grid-cols-12">
                <div class="md:col-span-5 space-y-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center">
                        <x-application-logo mark-class="h-8 w-8 shrink-0" text-class="text-base font-extrabold tracking-[-0.03em] text-zad-ink" />
                    </a>
                    <p class="max-w-sm text-sm leading-relaxed text-zad-muted">
                        Thời trang, phụ kiện công nghệ và đồ gia dụng tối giản cho không gian sống hằng ngày. Chọn lọc kỹ chất liệu, giao hàng toàn quốc.
                    </p>
                </div>

                <div class="md:col-span-2">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-zad-faint">Khám phá</h2>
                    <ul class="mt-4 space-y-2.5 text-sm text-zad-muted">
                        <li><a href="{{ route('products.all') }}" class="hover:text-zad-ink">Tất cả sản phẩm</a></li>
                        <li><a href="{{ route('cart.show') }}" class="hover:text-zad-ink">Giỏ hàng</a></li>
                        <li><a href="{{ route('order.show') }}" class="hover:text-zad-ink">Theo dõi đơn hàng</a></li>
                    </ul>
                </div>

                <div class="md:col-span-2">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-zad-faint">Danh mục</h2>
                    <ul class="mt-4 space-y-2.5 text-sm text-zad-muted">
                        @foreach ($navCategories->take(4) as $cat)
                            <li><a href="{{ route('products.category', $cat->id) }}" class="hover:text-zad-ink">{{ $cat->category_name }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-zad-faint">Showroom &amp; Hỗ trợ</h2>
                    <ul class="mt-4 space-y-2.5 text-sm text-zad-muted">
                        <li>{{ config('brand.address') }}</li>
                        <li>{{ config('brand.email') }}</li>
                        <li class="font-mono text-xs tabular-nums">1900 6868 (08:30 – 21:00)</li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 border-t border-zad-border pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-zad-faint">
                <p>&copy; {{ date('Y') }} The Zad. Bảo lưu mọi quyền.</p>
                <p>Thanh toán COD &amp; thẻ quốc tế · Miễn phí vận chuyển toàn quốc</p>
            </div>
        </div>
    </footer>

    {{-- Sticky Mobile Bottom Navigation Bar (< lg) --}}
    <nav aria-label="Thanh điều hướng nhanh di động"
         class="lg:hidden fixed bottom-0 inset-x-0 z-40 border-t border-zad-border bg-white/95 backdrop-blur-md safe-bottom">
        <div class="grid grid-cols-5 h-[56px]">
            <a href="{{ route('home') }}"
               class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-medium {{ request()->routeIs('home') ? 'text-zad-teal font-semibold' : 'text-zad-muted' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6h-6v6H4a1 1 0 01-1-1v-9.5z" />
                </svg>
                <span>Trang chủ</span>
            </a>
            <a href="{{ route('products.all') }}"
               class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-medium {{ request()->routeIs('products.*') ? 'text-zad-teal font-semibold' : 'text-zad-muted' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1.5" />
                    <rect x="14" y="3" width="7" height="7" rx="1.5" />
                    <rect x="3" y="14" width="7" height="7" rx="1.5" />
                    <rect x="14" y="14" width="7" height="7" rx="1.5" />
                </svg>
                <span>Sản phẩm</span>
            </a>
            <a href="{{ route('cart.show') }}"
               class="relative flex flex-col items-center justify-center gap-0.5 text-[11px] font-medium {{ request()->routeIs('cart.*') ? 'text-zad-teal font-semibold' : 'text-zad-muted' }}">
                <span class="relative">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6h13" />
                    </svg>
                    <span data-cart-badge class="absolute -top-1.5 -right-2.5 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-zad-teal px-1 font-mono text-[10px] font-bold text-white tabular-nums transition-transform duration-200 {{ $cartCount > 0 ? '' : 'hidden' }}">
                        {{ $cartCount }}
                    </span>
                </span>
                <span>Giỏ hàng</span>
            </a>
            <a href="{{ auth()->check() ? route('order.show') : route('login') }}"
               class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-medium {{ request()->routeIs('order.*') ? 'text-zad-teal font-semibold' : 'text-zad-muted' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2" />
                </svg>
                <span>Đơn hàng</span>
            </a>
            <a href="{{ auth()->check() ? route('profile.show') : route('login') }}"
               class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-medium {{ request()->routeIs('profile.*', 'login', 'register') ? 'text-zad-teal font-semibold' : 'text-zad-muted' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span>{{ auth()->check() ? 'Tài khoản' : 'Đăng nhập' }}</span>
            </a>
        </div>
    </nav>

    <div id="zad-toast-root" aria-live="polite" class="fixed bottom-20 lg:bottom-6 right-4 sm:right-6 z-[80] flex flex-col items-end gap-2 pointer-events-none"></div>
</body>
</html>
