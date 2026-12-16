<x-action-section>
    <x-slot name="title">
        Thiết bị đăng nhập
    </x-slot>

    <x-slot name="description">
        Kiểm tra trình duyệt đang truy cập tài khoản và đăng xuất từ xa khi cần.
    </x-slot>

    <x-slot name="content">
        <p class="max-w-xl text-sm leading-relaxed text-zad-muted">
            Nếu phát hiện thiết bị lạ hoặc nghi ngờ lộ mật khẩu, bạn có thể đăng xuất khỏi toàn bộ các trình duyệt khác chỉ bằng một lần xác nhận.
        </p>

        @if (count($this->sessions) > 0)
            <div class="mt-5 space-y-3">
                @foreach ($this->sessions as $session)
                    <div class="flex items-center gap-3.5 rounded-2xl border border-black/[0.06] bg-zad-bg/60 px-4 py-3.5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-zad-ink ring-1 ring-black/[0.06]">
                            @if ($session->agent->isDesktop())
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                                </svg>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="text-sm font-semibold text-zad-ink">
                                {{ $session->agent->platform() ? $session->agent->platform() : 'Không rõ hệ điều hành' }} &middot; {{ $session->agent->browser() ? $session->agent->browser() : 'Không rõ trình duyệt' }}
                            </div>

                            <div class="mt-0.5 flex flex-wrap items-center gap-2 text-xs text-zad-muted">
                                <span class="font-mono">{{ $session->ip_address }}</span>
                                @if ($session->is_current_device)
                                    <span class="inline-flex items-center rounded-full bg-zad-tealSoft px-2 py-0.5 font-semibold text-zad-teal">
                                        Thiết bị hiện tại
                                    </span>
                                @else
                                    <span>Hoạt động gần nhất: {{ $session->last_active }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-5 flex flex-wrap items-center gap-3">
            <x-button wire:click="confirmLogout" wire:loading.attr="disabled">
                Đăng xuất thiết bị khác
            </x-button>

            <x-action-message class="text-sm font-medium text-zad-teal" on="loggedOut">
                Đã đăng xuất.
            </x-action-message>
        </div>

        <!-- Log Out Other Devices Confirmation Modal -->
        <x-dialog-modal wire:model="confirmingLogout">
            <x-slot name="title">
                Đăng xuất thiết bị khác
            </x-slot>

            <x-slot name="content">
                Nhập mật khẩu hiện tại để xác nhận đăng xuất tài khoản khỏi tất cả các trình duyệt và thiết bị khác.

                <div class="mt-4" x-data="{}" x-on:confirming-logout-other-browser-sessions.window="setTimeout(() => $refs.password.focus(), 250)">
                    <x-input type="password" class="mt-1 block w-full sm:w-3/4"
                                autocomplete="current-password"
                                placeholder="Mật khẩu hiện tại"
                                x-ref="password"
                                wire:model.defer="password"
                                wire:keydown.enter="logoutOtherBrowserSessions" />

                    <x-input-error for="password" class="mt-2" />
                </div>
            </x-slot>

            <x-slot name="footer">
                <x-secondary-button wire:click="$toggle('confirmingLogout')" wire:loading.attr="disabled">
                    Hủy
                </x-secondary-button>

                <x-button wire:click="logoutOtherBrowserSessions" wire:loading.attr="disabled">
                    Đăng xuất thiết bị khác
                </x-button>
            </x-slot>
        </x-dialog-modal>
    </x-slot>
</x-action-section>
