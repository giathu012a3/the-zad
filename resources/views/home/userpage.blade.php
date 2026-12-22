@extends('layouts.shop')

@section('title', 'The Zad — Không gian mua sắm chọn lọc')

@section('content')
<div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-10 pb-16 space-y-12 lg:space-y-20">
    {{-- Editorial Split Hero (Qiaomu UI Minimalism + Aveden) --}}
    <section class="pt-2 lg:pt-8 grid items-center gap-7 lg:gap-10 lg:grid-cols-12">
        <div class="min-w-0 order-2 lg:order-1 lg:col-span-6 space-y-5 lg:space-y-7">
            <h1 class="text-3xl sm:text-5xl lg:text-[3.5rem] font-extrabold tracking-[-0.03em] leading-[1.08] text-zad-ink">
                Thiết kế tinh gọn cho nhịp sống hiện đại.
            </h1>
            <p class="max-w-lg text-sm sm:text-lg leading-relaxed text-zad-muted">
                Thời trang, thiết bị âm thanh và đồ gia dụng chọn lọc kỹ từng chất liệu — mặc thoải mái, dùng bền mỗi ngày.
            </p>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('products.all') }}" class="inline-flex items-center gap-2 rounded-full bg-zad-ink px-6 py-3 sm:px-7 sm:py-3.5 text-sm font-semibold text-white hover:bg-zad-teal transition-colors">
                    <span>Mua sắm ngay</span>
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="#collections-bento" class="rounded-full border border-zad-border bg-white px-5 py-3 sm:px-6 sm:py-3.5 text-sm font-semibold text-zad-ink hover:border-zad-ink transition-colors">
                    Bộ sưu tập
                </a>
            </div>

            {{-- Aveden underline category navigation (single-row horizontal scroll on mobile) --}}
            <nav aria-label="Danh mục nhanh" class="pt-3 border-t border-zad-border">
                <ul class="flex items-center gap-6 overflow-x-auto no-scrollbar whitespace-nowrap text-sm sm:text-[15px] pb-1">
                    <li class="shrink-0">
                        <a href="{{ route('products.all') }}" class="inline-block pb-1.5 font-semibold text-zad-ink border-b-2 border-zad-ink">
                            Tất cả
                        </a>
                    </li>
                    @foreach ($categories as $cat)
                        <li class="shrink-0">
                            <a href="{{ route('products.category', $cat->id) }}" class="inline-block pb-1.5 font-medium text-zad-muted hover:text-zad-ink border-b-2 border-transparent hover:border-zad-ink transition-colors">
                                {{ $cat->category_name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>

        <div class="min-w-0 order-1 lg:order-2 lg:col-span-6">
            <div class="relative overflow-hidden rounded-[22px] sm:rounded-[26px] bg-zad-frame shadow-[0_16px_40px_rgba(17,17,19,0.08)]">
                <img src="{{ asset('images/hero-the-zad.jpg') }}"
                     alt="Bộ sưu tập tuyển chọn The Zad trên mặt đá travertine"
                     fetchpriority="high"
                     class="aspect-[16/10] sm:aspect-[16/11] w-full object-cover">
                <div class="hidden sm:block absolute bottom-4 left-4 right-auto max-w-xs rounded-2xl bg-white/90 backdrop-blur-md p-4 shadow-sm">
                    <p class="text-xs font-medium text-zad-faint">Bộ sưu tập mới</p>
                    <p class="mt-0.5 text-sm font-bold text-zad-ink">Chất liệu tự nhiên · Đổi trả trong 7 ngày</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Qiaomu UI Bento Grid Collections --}}
    @php
        $catFashion = $categories->firstWhere('category_name', 'Thời trang');
        $catTech = $categories->firstWhere('category_name', 'Điện tử');
        $catHome = $categories->firstWhere('category_name', 'Gia dụng');
        $catSport = $categories->firstWhere('category_name', 'Thể thao');
    @endphp
    <section id="collections-bento" aria-labelledby="bento-heading" class="space-y-5">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 id="bento-heading" class="text-xl sm:text-3xl font-bold tracking-[-0.02em] text-zad-ink">
                Bộ sưu tập nổi bật. <span class="text-zad-faint">Theo không gian sống.</span>
            </h2>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 md:grid-rows-2 gap-3 sm:gap-4 md:h-[460px]">
            <a href="{{ $catFashion ? route('products.category', $catFashion->id) : route('products.all') }}"
               class="group relative col-span-2 md:row-span-2 min-h-[210px] sm:min-h-[280px] overflow-hidden rounded-[20px] sm:rounded-[22px] bg-zad-frame">
                <img src="{{ asset('product/zad-fashion-jacket.jpg') }}" alt="Thời trang tối giản The Zad" loading="lazy"
                     class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4 sm:bottom-6 sm:left-6 sm:right-6 text-white">
                    <span class="inline-block rounded-full bg-white/20 backdrop-blur-xs px-2.5 py-0.5 sm:px-3 sm:py-1 text-[11px] sm:text-xs font-medium">Thời trang</span>
                    <h3 class="mt-1.5 text-lg sm:text-2xl font-bold tracking-tight">Tủ đồ Linen &amp; Oxford</h3>
                    <p class="mt-0.5 hidden sm:block text-sm text-white/80">Phom dáng thoải mái, thoáng khí cho khí hậu nhiệt đới.</p>
                </div>
            </a>

            <a href="{{ $catTech ? route('products.category', $catTech->id) : route('products.all') }}"
               class="group relative col-span-2 min-h-[160px] sm:min-h-[210px] overflow-hidden rounded-[20px] sm:rounded-[22px] bg-zad-frame">
                <img src="{{ asset('product/zad-tech-headphones.jpg') }}" alt="Thiết bị công nghệ & âm thanh" loading="lazy"
                     class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/15 to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4 sm:bottom-5 sm:left-5 sm:right-5 text-white">
                    <span class="inline-block rounded-full bg-white/20 backdrop-blur-xs px-2.5 py-0.5 text-[11px] font-medium">Điện tử</span>
                    <h3 class="mt-1 text-base sm:text-lg font-bold">Âm thanh &amp; Góc làm việc</h3>
                </div>
            </a>

            <a href="{{ $catHome ? route('products.category', $catHome->id) : route('products.all') }}"
               class="group relative min-h-[150px] sm:min-h-[210px] overflow-hidden rounded-[20px] sm:rounded-[22px] bg-zad-frame">
                <img src="{{ asset('product/zad-home-teaset.jpg') }}" alt="Đồ gia dụng gốm & ánh sáng" loading="lazy"
                     class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/15 to-transparent"></div>
                <div class="absolute bottom-3.5 left-3.5 right-3.5 sm:bottom-5 sm:left-5 sm:right-5 text-white">
                    <span class="inline-block rounded-full bg-white/20 backdrop-blur-xs px-2 py-0.5 text-[10px] sm:text-[11px] font-medium">Gia dụng</span>
                    <h3 class="mt-1 text-sm sm:text-base font-bold">Gốm &amp; Đèn bàn</h3>
                </div>
            </a>

            <a href="{{ $catSport ? route('products.category', $catSport->id) : route('products.all') }}"
               class="group relative min-h-[150px] sm:min-h-[210px] overflow-hidden rounded-[20px] sm:rounded-[22px] bg-zad-frame">
                <img src="{{ asset('product/zad-sport-backpack.jpg') }}" alt="Phụ kiện di chuyển & thể thao" loading="lazy"
                     class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/15 to-transparent"></div>
                <div class="absolute bottom-3.5 left-3.5 right-3.5 sm:bottom-5 sm:left-5 sm:right-5 text-white">
                    <span class="inline-block rounded-full bg-white/20 backdrop-blur-xs px-2 py-0.5 text-[10px] sm:text-[11px] font-medium">Thể thao</span>
                    <h3 class="mt-1 text-sm sm:text-base font-bold">Balo 22L</h3>
                </div>
            </a>
        </div>
    </section>

    {{-- Featured Products Showcase --}}
    <section aria-labelledby="featured-heading" class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 id="featured-heading" class="text-xl sm:text-3xl font-bold tracking-[-0.02em] text-zad-ink">
                Mới lên kệ. <span class="text-zad-faint">Sẵn sàng giao ngay.</span>
            </h2>
            <a href="{{ route('products.all') }}" class="inline-flex items-center gap-1.5 rounded-full border border-zad-border bg-white px-4 py-2 text-xs font-semibold text-zad-ink hover:border-zad-ink transition-colors">
                <span>Xem tất cả</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        @if ($product->isEmpty())
            <div class="rounded-[22px] bg-white p-14 text-center shadow-[0_2px_12px_rgba(15,23,42,0.04)]">
                <p class="text-base font-semibold text-zad-ink">Hiện chưa có sản phẩm nào được đăng bán.</p>
            </div>
        @else
            <div class="grid grid-cols-2 gap-3 sm:gap-6 lg:grid-cols-3">
                @foreach ($product as $item)
                    @include('home.partials.product-card', ['item' => $item])
                @endforeach
            </div>

            <div class="pt-2">
                {{ $product->withQueryString()->links() }}
            </div>
        @endif
    </section>

    {{-- Interactive Service Strip & Editorial Marquee --}}
    <section aria-label="Cam kết dịch vụ"
             x-data="{ shown: !('IntersectionObserver' in window) }"
             x-init="if (!shown) { const io = new IntersectionObserver((entries) => { if (entries[0].isIntersecting) { shown = true; io.disconnect(); } }, { threshold: 0.15 }); io.observe($el); }"
             class="space-y-5">
        <div class="zad-marquee-wrap overflow-hidden rounded-2xl bg-zad-ink py-3 text-white shadow-[0_6px_20px_rgba(17,17,19,0.08)]">
            <div class="zad-marquee-track items-center text-xs sm:text-sm font-medium tracking-wide">
                @foreach (range(1, 2) as $loopPass)
                    <div class="flex shrink-0 items-center gap-8 pr-8" @if ($loopPass === 2) aria-hidden="true" @endif>
                        <span class="inline-flex items-center gap-2.5 whitespace-nowrap">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#14B8A6]"></span>
                            Miễn phí vận chuyển toàn quốc
                        </span>
                        <span class="inline-flex items-center gap-2.5 whitespace-nowrap">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#14B8A6]"></span>
                            Đổi trả miễn phí 7 ngày
                        </span>
                        <span class="inline-flex items-center gap-2.5 whitespace-nowrap">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#14B8A6]"></span>
                            Kiểm hàng trước khi thanh toán COD
                        </span>
                        <span class="inline-flex items-center gap-2.5 whitespace-nowrap">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#14B8A6]"></span>
                            Thanh toán thẻ Visa · Mastercard bảo mật
                        </span>
                        <span class="inline-flex items-center gap-2.5 whitespace-nowrap">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#14B8A6]"></span>
                            Thiết kế tối giản The Zad
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                 class="group relative overflow-hidden rounded-[22px] border border-zad-border/80 bg-white p-6 shadow-[0_2px_12px_rgba(15,23,42,0.04)] transition-all duration-300 ease-out delay-0 hover:-translate-y-1.5 hover:border-zad-teal/40 hover:shadow-[0_14px_30px_rgba(15,118,110,0.10)]">
                <div class="flex items-center justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-zad-tealSoft text-zad-teal transition-all duration-300 group-hover:bg-zad-teal group-hover:text-white group-hover:scale-105 group-hover:-rotate-3">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <rect x="2.5" y="5.5" width="19" height="13" rx="2.5" />
                            <path stroke-linecap="round" d="M2.5 10h19M6.5 15h4" />
                        </svg>
                    </span>
                    <span class="font-mono text-xs font-semibold text-zad-faint tabular-nums">01</span>
                </div>
                <p class="mt-4 text-base font-bold text-zad-ink">Thanh toán linh hoạt, bảo mật</p>
                <p class="mt-1.5 text-sm leading-relaxed text-zad-muted">Nhận hàng mới thanh toán (COD) hoặc trả thẻ Visa, Mastercard nhanh gọn.</p>
                <span aria-hidden="true" class="absolute inset-x-0 bottom-0 h-[3px] bg-zad-teal origin-left scale-x-0 transition-transform duration-300 group-hover:scale-x-100"></span>
            </div>

            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                 class="group relative overflow-hidden rounded-[22px] border border-zad-border/80 bg-white p-6 shadow-[0_2px_12px_rgba(15,23,42,0.04)] transition-all duration-300 ease-out delay-100 hover:-translate-y-1.5 hover:border-zad-teal/40 hover:shadow-[0_14px_30px_rgba(15,118,110,0.10)]">
                <div class="flex items-center justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-zad-tealSoft text-zad-teal transition-all duration-300 group-hover:bg-zad-teal group-hover:text-white group-hover:scale-105 group-hover:-rotate-3">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 6.5h11v9H3zM14 9.5h4.2l2.8 3.2v2.8H14" />
                            <circle cx="7" cy="17.5" r="2" />
                            <circle cx="17.5" cy="17.5" r="2" />
                        </svg>
                    </span>
                    <span class="font-mono text-xs font-semibold text-zad-faint tabular-nums">02</span>
                </div>
                <p class="mt-4 text-base font-bold text-zad-ink">Giao nhanh 2–4 ngày toàn quốc</p>
                <p class="mt-1.5 text-sm leading-relaxed text-zad-muted">Đóng gói chống sốc hai lớp, miễn phí vận chuyển cho mọi đơn hàng.</p>
                <span aria-hidden="true" class="absolute inset-x-0 bottom-0 h-[3px] bg-zad-teal origin-left scale-x-0 transition-transform duration-300 group-hover:scale-x-100"></span>
            </div>

            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                 class="group relative overflow-hidden rounded-[22px] border border-zad-border/80 bg-white p-6 shadow-[0_2px_12px_rgba(15,23,42,0.04)] transition-all duration-300 ease-out delay-200 hover:-translate-y-1.5 hover:border-zad-teal/40 hover:shadow-[0_14px_30px_rgba(15,118,110,0.10)]">
                <div class="flex items-center justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-zad-tealSoft text-zad-teal transition-all duration-300 group-hover:bg-zad-teal group-hover:text-white group-hover:scale-105 group-hover:-rotate-3">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 10a8 8 0 0114.9-3.9M20 4v4h-4M20 14a8 8 0 01-14.9 3.9M4 20v-4h4" />
                        </svg>
                    </span>
                    <span class="font-mono text-xs font-semibold text-zad-faint tabular-nums">03</span>
                </div>
                <p class="mt-4 text-base font-bold text-zad-ink">Đổi trả miễn phí trong 7 ngày</p>
                <p class="mt-1.5 text-sm leading-relaxed text-zad-muted">Hỗ trợ đổi size hoặc hoàn tiền nhanh nếu sản phẩm có lỗi từ nhà sản xuất.</p>
                <span aria-hidden="true" class="absolute inset-x-0 bottom-0 h-[3px] bg-zad-teal origin-left scale-x-0 transition-transform duration-300 group-hover:scale-x-100"></span>
            </div>
        </div>
    </section>

    {{-- Community Comments --}}
    <section aria-labelledby="community-heading" class="rounded-[26px] bg-white p-6 sm:p-10 shadow-[0_2px_12px_rgba(15,23,42,0.04)]">
        <div class="grid gap-8 lg:grid-cols-12 items-start">
            <div class="lg:col-span-5 space-y-5">
                <div class="space-y-2">
                    <h2 id="community-heading" class="text-2xl font-bold tracking-[-0.02em] text-zad-ink">
                        Hỏi đáp cùng The Zad.
                    </h2>
                    <p class="text-sm leading-relaxed text-zad-muted">
                        Cần tư vấn chọn size, chất liệu hay thời gian giao hàng? Để lại câu hỏi, cửa hàng sẽ phản hồi sớm.
                    </p>
                </div>

                <form action="{{ route('comment.add') }}" method="POST" class="space-y-3">
                    @csrf
                    <label for="home-comment" class="block text-sm font-medium text-zad-ink">Câu hỏi của bạn</label>
                    <textarea id="home-comment" name="comment" rows="3" required
                              placeholder="Ví dụ: Áo khoác Linen 1m72 nặng 65kg mặc size nào vừa?..."
                              class="w-full rounded-2xl border border-zad-border bg-zad-frame/70 px-4 py-3 text-sm text-zad-ink placeholder:text-zad-faint focus:border-zad-teal focus:bg-white focus:ring-0">{{ old('comment') }}</textarea>
                    <button type="submit" class="rounded-full bg-zad-ink px-6 py-2.5 text-sm font-semibold text-white hover:bg-zad-teal transition-colors">
                        Gửi câu hỏi
                    </button>
                </form>
            </div>

            <div class="lg:col-span-7 space-y-4">
                @forelse ($comment as $singleComment)
                    <div x-data="{ openReply: false }" class="rounded-2xl border border-zad-border bg-zad-bg/60 p-5 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm font-bold text-zad-ink">{{ $singleComment->name }}</span>
                            <span class="text-xs text-zad-faint">{{ optional($singleComment->created_at)->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm leading-relaxed text-zad-muted">{{ $singleComment->comments }}</p>

                        <button type="button" @click="openReply = !openReply" class="text-xs font-semibold text-zad-teal hover:underline">
                            Trả lời
                        </button>

                        @if ($singleComment->replies->isNotEmpty())
                            <div class="mt-3 space-y-2 border-l-2 border-zad-tealBorder pl-4">
                                @foreach ($singleComment->replies as $rep)
                                    <div class="rounded-xl bg-white p-3.5 border border-zad-border">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-xs font-bold text-zad-ink">{{ $rep->name }}</span>
                                            <span class="text-xs text-zad-faint">{{ optional($rep->created_at)->diffForHumans() }}</span>
                                        </div>
                                        <p class="mt-1 text-sm text-zad-muted">{{ $rep->reyly }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <form x-show="openReply" x-transition style="display: none;" action="{{ route('reply.add') }}" method="POST" class="pt-2 space-y-2">
                            @csrf
                            <input type="hidden" name="commentId" value="{{ $singleComment->id }}">
                            <label for="reply-{{ $singleComment->id }}" class="sr-only">Nội dung phản hồi</label>
                            <textarea id="reply-{{ $singleComment->id }}" name="reply" rows="2" required
                                      placeholder="Viết phản hồi của bạn..."
                                      class="w-full rounded-xl border border-zad-border bg-white px-3.5 py-2 text-sm text-zad-ink focus:border-zad-teal focus:ring-0"></textarea>
                            <div class="flex items-center gap-2">
                                <button type="submit" class="rounded-full bg-zad-ink px-4 py-1.5 text-xs font-semibold text-white hover:bg-zad-teal">Gửi phản hồi</button>
                                <button type="button" @click="openReply = false" class="rounded-full px-3 py-1.5 text-xs font-medium text-zad-muted hover:text-zad-ink">Đóng</button>
                            </div>
                        </form>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-zad-border bg-zad-bg/40 p-8 text-center">
                        <p class="text-sm text-zad-muted">Chưa có câu hỏi nào. Bạn có thể gửi thắc mắc ngay bên cạnh.</p>
                    </div>
                @endforelse

                @if ($comment->hasPages())
                    <div class="pt-2">
                        {{ $comment->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection
