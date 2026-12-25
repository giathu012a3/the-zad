<!DOCTYPE html>
<html lang="vi">
<head>
    <x-head-meta :title="config('brand.name')" />
</head>
<body class="min-h-screen bg-zad-bg text-zad-ink font-sans antialiased">
    <div class="min-h-screen grid lg:grid-cols-12">
        <div class="hidden lg:block lg:col-span-5 relative bg-zad-frame overflow-hidden">
            <img src="{{ asset(config('brand.hero_image')) }}" alt="Không gian thiết kế {{ config('brand.name') }}" class="h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent"></div>
            <div class="absolute bottom-10 left-10 right-10 text-white space-y-2">
                <x-application-logo variant="white" mark-class="h-6 w-6 shrink-0" text-class="text-sm font-extrabold tracking-widest text-white" />
                <p class="text-2xl font-bold leading-snug">{{ config('brand.tagline') }}</p>
            </div>
        </div>

        <div class="lg:col-span-7 flex flex-col px-4 sm:px-8">
            {{-- Top bar of the form panel: back link sits in the panel corner, not floating over the card --}}
            <div class="flex h-16 sm:h-20 items-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full border border-zad-border bg-white px-4 py-2 text-sm font-medium text-zad-ink shadow-[0_1px_2px_rgba(15,23,42,0.04)] hover:border-zad-ink transition-colors">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                    </svg>
                    <span>Cửa hàng</span>
                </a>
            </div>
            <div class="flex-1 flex flex-col justify-center pb-16">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
