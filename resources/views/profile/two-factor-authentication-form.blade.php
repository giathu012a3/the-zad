<x-action-section>
    <x-slot name="title">
        Xác thực hai lớp
    </x-slot>

    <x-slot name="description">
        Thêm mã xác nhận từ điện thoại mỗi lần đăng nhập.
    </x-slot>

    <x-slot name="content">
        <div class="flex flex-wrap items-center gap-2.5">
            @if ($this->enabled)
                @if ($showingConfirmation)
                    <span class="inline-flex items-center rounded-full bg-zad-tealSoft px-3 py-1 text-xs font-semibold text-zad-teal">
                        Chờ xác nhận
                    </span>
                    <h4 class="text-base font-bold text-zad-ink">Hoàn tất bật xác thực hai lớp.</h4>
                @else
                    <span class="inline-flex items-center rounded-full bg-zad-tealSoft px-3 py-1 text-xs font-semibold text-zad-teal">
                        Đang bật
                    </span>
                    <h4 class="text-base font-bold text-zad-ink">Tài khoản đã được bảo vệ hai lớp.</h4>
                @endif
            @else
                <span class="inline-flex items-center rounded-full bg-zad-frame px-3 py-1 text-xs font-semibold text-zad-muted">
                    Chưa bật
                </span>
                <h4 class="text-base font-bold text-zad-ink">Bạn chưa bật xác thực hai lớp.</h4>
            @endif
        </div>

        <p class="mt-3 max-w-xl text-sm leading-relaxed text-zad-muted">
            Khi bật tính năng này, hệ thống sẽ yêu cầu mã bảo mật 6 chữ số từ ứng dụng Google Authenticator hoặc ứng dụng tạo mã trên điện thoại khi bạn đăng nhập.
        </p>

        @if ($this->enabled)
            @if ($showingQrCode)
                <div class="mt-4 max-w-xl text-sm text-zad-ink">
                    <p class="font-semibold">
                        @if ($showingConfirmation)
                            Quét mã QR bên dưới bằng ứng dụng xác thực và nhập mã OTP để hoàn tất.
                        @else
                            Xác thực hai lớp đã bật. Quét mã QR bằng ứng dụng xác thực hoặc dùng khóa thiết lập bên dưới.
                        @endif
                    </p>
                </div>

                <div class="mt-4 inline-block rounded-2xl border border-black/[0.06] bg-zad-bg/60 p-4">
                    {!! $this->user->twoFactorQrCodeSvg() !!}
                </div>

                <div class="mt-4 max-w-xl text-sm text-zad-muted">
                    <p class="font-semibold text-zad-ink">
                        Khóa thiết lập:
                        <span class="font-mono text-xs text-zad-teal">{{ decrypt($this->user->two_factor_secret) }}</span>
                    </p>
                </div>

                @if ($showingConfirmation)
                    <div class="mt-4">
                        <x-label for="code" value="Mã xác thực 6 chữ số" />

                        <x-input id="code" type="text" name="code" class="block w-full sm:w-1/2" inputmode="numeric" autofocus autocomplete="one-time-code"
                            wire:model.defer="code"
                            wire:keydown.enter="confirmTwoFactorAuthentication" />

                        <x-input-error for="code" class="mt-2" />
                    </div>
                @endif
            @endif

            @if ($showingRecoveryCodes)
                <div class="mt-4 max-w-xl text-sm text-zad-ink">
                    <p class="font-semibold">
                        Lưu lại các mã khôi phục bên dưới ở nơi an toàn. Bạn có thể dùng chúng khi mất điện thoại.
                    </p>
                </div>

                <div class="mt-3 grid max-w-xl grid-cols-1 gap-1.5 rounded-2xl border border-black/[0.06] bg-zad-bg p-4 font-mono text-sm text-zad-ink sm:grid-cols-2">
                    @foreach (json_decode(decrypt($this->user->two_factor_recovery_codes), true) as $code)
                        <div>{{ $code }}</div>
                    @endforeach
                </div>
            @endif
        @endif

        <div class="mt-5 flex flex-wrap gap-2.5">
            @if (! $this->enabled)
                <x-confirms-password wire:then="enableTwoFactorAuthentication">
                    <x-button type="button" wire:loading.attr="disabled">
                        Bật xác thực hai lớp
                    </x-button>
                </x-confirms-password>
            @else
                @if ($showingRecoveryCodes)
                    <x-confirms-password wire:then="regenerateRecoveryCodes">
                        <x-secondary-button>
                            Tạo lại mã khôi phục
                        </x-secondary-button>
                    </x-confirms-password>
                @elseif ($showingConfirmation)
                    <x-confirms-password wire:then="confirmTwoFactorAuthentication">
                        <x-button type="button" wire:loading.attr="disabled">
                            Xác nhận
                        </x-button>
                    </x-confirms-password>
                @else
                    <x-confirms-password wire:then="showRecoveryCodes">
                        <x-secondary-button>
                            Xem mã khôi phục
                        </x-secondary-button>
                    </x-confirms-password>
                @endif

                @if ($showingConfirmation)
                    <x-confirms-password wire:then="disableTwoFactorAuthentication">
                        <x-secondary-button wire:loading.attr="disabled">
                            Hủy
                        </x-secondary-button>
                    </x-confirms-password>
                @else
                    <x-confirms-password wire:then="disableTwoFactorAuthentication">
                        <x-danger-button wire:loading.attr="disabled">
                            Tắt xác thực
                        </x-danger-button>
                    </x-confirms-password>
                @endif
            @endif
        </div>
    </x-slot>
</x-action-section>
