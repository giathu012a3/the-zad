<x-app-layout>
    @php
        $user = auth()->user();
        $ordersCount = $user->orders()->count();
        $cartCount = (int) $user->carts()->sum('quantity');
        $words = preg_split('/\s+/u', trim((string) $user->name)) ?: ['Z'];
        $initials = mb_strtoupper(
            mb_substr($words[0] ?? 'Z', 0, 1, 'UTF-8') .
            (count($words) > 1 ? mb_substr(end($words), 0, 1, 'UTF-8') : ''),
            'UTF-8'
        );
        $memberSince = optional($user->created_at)->format('m/Y');
    @endphp

    <div
        x-data="{
            tab: 'profile',
            setTab(next) {
                this.tab = next;
                if (window.history && window.history.replaceState) {
                    window.history.replaceState(null, '', '#' + next);
                }
            }
        }"
        x-init="
            const h = window.location.hash.replace('#', '');
            if (['profile', 'security', 'sessions', 'danger'].includes(h)) {
                tab = h;
            }
        "
        class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10"
    >
        {{-- Account Overview Card --}}
        <section class="mb-7 rounded-[24px] border border-black/[0.06] bg-white p-6 shadow-sm sm:p-7">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-start gap-4 sm:items-center sm:gap-5">
                    @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                        <img
                            src="{{ $user->profile_photo_url }}"
                            alt="{{ $user->name }}"
                            class="h-16 w-16 shrink-0 rounded-2xl object-cover ring-1 ring-black/[0.08]"
                        >
                    @else
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-zad-ink text-xl font-extrabold tracking-tight text-white">
                            {{ $initials }}
                        </div>
                    @endif

                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-[0.08em] text-zad-teal">
                            Hồ sơ tài khoản
                        </p>
                        <div class="mt-1 flex flex-wrap items-center gap-2.5">
                            <h1 class="truncate text-2xl font-extrabold tracking-[-0.02em] text-zad-ink">
                                {{ $user->name }}
                            </h1>
                            <span class="inline-flex items-center rounded-full bg-zad-tealSoft px-2.5 py-0.5 text-xs font-semibold text-zad-teal">
                                {{ $user->usertype == '1' ? 'Quản trị viên' : 'Thành viên The Zad' }}
                            </span>
                        </div>
                        <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-zad-muted">
                            <span class="truncate">{{ $user->email }}</span>
                            @if ($memberSince)
                                <span aria-hidden="true" class="text-zad-faint">•</span>
                                <span>Tham gia từ {{ $memberSince }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a
                        href="{{ route('order.show') }}"
                        class="flex items-center gap-3 rounded-2xl border border-black/[0.06] bg-zad-bg/70 px-4 py-2.5 transition hover:border-zad-tealBorder hover:bg-zad-tealSoft/50"
                    >
                        <span class="text-xs font-medium text-zad-muted">Đơn hàng</span>
                        <span class="font-mono text-base font-bold tabular-nums text-zad-ink">{{ $ordersCount }}</span>
                    </a>

                    <a
                        href="{{ route('cart.show') }}"
                        class="flex items-center gap-3 rounded-2xl border border-black/[0.06] bg-zad-bg/70 px-4 py-2.5 transition hover:border-zad-tealBorder hover:bg-zad-tealSoft/50"
                    >
                        <span class="text-xs font-medium text-zad-muted">Giỏ hàng</span>
                        <span class="font-mono text-base font-bold tabular-nums text-zad-ink">{{ $cartCount }}</span>
                    </a>

                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center justify-center rounded-full bg-zad-ink px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-zad-teal"
                    >
                        Tiếp tục mua sắm
                    </a>
                </div>
            </div>
        </section>

        {{-- 2-Column Account Workspace --}}
        <div class="grid grid-cols-1 items-start gap-7 lg:grid-cols-12">
            {{-- Left Navigation Rail / Mobile Pill Bar --}}
            <aside class="min-w-0 lg:sticky lg:top-8 lg:col-span-4 xl:col-span-3">
                <div class="no-scrollbar flex gap-2 overflow-x-auto pb-1 lg:block lg:space-y-1.5 lg:overflow-visible lg:rounded-[22px] lg:border lg:border-black/[0.06] lg:bg-white lg:p-3 lg:shadow-sm">
                    <button
                        type="button"
                        @click="setTab('profile')"
                        :class="tab === 'profile' ? 'bg-zad-ink text-white shadow-sm' : 'bg-white lg:bg-transparent text-zad-muted border border-black/[0.06] lg:border-transparent hover:bg-zad-frame hover:text-zad-ink'"
                        class="flex shrink-0 items-center gap-2.5 whitespace-nowrap rounded-full px-4 py-2.5 text-sm font-semibold transition lg:w-full lg:rounded-xl lg:px-3.5"
                    >
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        <span>Thông tin cá nhân</span>
                    </button>

                    <button
                        type="button"
                        @click="setTab('security')"
                        :class="tab === 'security' ? 'bg-zad-ink text-white shadow-sm' : 'bg-white lg:bg-transparent text-zad-muted border border-black/[0.06] lg:border-transparent hover:bg-zad-frame hover:text-zad-ink'"
                        class="flex shrink-0 items-center gap-2.5 whitespace-nowrap rounded-full px-4 py-2.5 text-sm font-semibold transition lg:w-full lg:rounded-xl lg:px-3.5"
                    >
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                        <span>Mật khẩu &amp; Bảo mật</span>
                    </button>

                    <button
                        type="button"
                        @click="setTab('sessions')"
                        :class="tab === 'sessions' ? 'bg-zad-ink text-white shadow-sm' : 'bg-white lg:bg-transparent text-zad-muted border border-black/[0.06] lg:border-transparent hover:bg-zad-frame hover:text-zad-ink'"
                        class="flex shrink-0 items-center gap-2.5 whitespace-nowrap rounded-full px-4 py-2.5 text-sm font-semibold transition lg:w-full lg:rounded-xl lg:px-3.5"
                    >
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                        </svg>
                        <span>Thiết bị đăng nhập</span>
                    </button>

                    @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                        <button
                            type="button"
                            @click="setTab('danger')"
                            :class="tab === 'danger' ? 'bg-zad-accent text-white shadow-sm' : 'bg-white lg:bg-transparent text-zad-accent border border-zad-accent/20 lg:border-transparent hover:bg-zad-accentSoft'"
                            class="flex shrink-0 items-center gap-2.5 whitespace-nowrap rounded-full px-4 py-2.5 text-sm font-semibold transition lg:w-full lg:rounded-xl lg:px-3.5"
                        >
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                            <span>Xóa tài khoản</span>
                        </button>
                    @endif

                    <div class="hidden lg:flex lg:flex-col gap-1 border-t border-black/[0.06] pt-3 mt-3">
                        <a
                            href="{{ route('order.show') }}"
                            class="flex items-center justify-between rounded-xl px-3.5 py-2 text-sm font-medium text-zad-muted transition hover:bg-zad-bg hover:text-zad-ink"
                        >
                            <span>Đơn hàng của tôi</span>
                            <span class="font-mono text-xs text-zad-faint">{{ $ordersCount }}</span>
                        </a>
                        <a
                            href="{{ route('cart.show') }}"
                            class="flex items-center justify-between rounded-xl px-3.5 py-2 text-sm font-medium text-zad-muted transition hover:bg-zad-bg hover:text-zad-ink"
                        >
                            <span>Giỏ hàng</span>
                            <span class="font-mono text-xs text-zad-faint">{{ $cartCount }}</span>
                        </a>
                        @if ($user->usertype == '1')
                            <a
                                href="{{ route('admin.dashboard') }}"
                                class="flex items-center justify-between rounded-xl px-3.5 py-2 text-sm font-semibold text-zad-teal transition hover:bg-zad-tealSoft"
                            >
                                <span>Bảng quản trị</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                    </div>
                </div>
            </aside>

            {{-- Right Content Column --}}
            <div class="min-w-0 lg:col-span-8 xl:col-span-9">
                <div x-show="tab === 'profile'">
                    @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                        @livewire('profile.update-profile-information-form')
                    @endif
                </div>

                <div x-show="tab === 'security'" x-cloak class="space-y-6">
                    @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                        @livewire('profile.update-password-form')
                    @endif

                    @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                        @livewire('profile.two-factor-authentication-form')
                    @endif
                </div>

                <div x-show="tab === 'sessions'" x-cloak>
                    @livewire('profile.logout-other-browser-sessions-form')
                </div>

                @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                    <div x-show="tab === 'danger'" x-cloak>
                        @livewire('profile.delete-user-form')
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
