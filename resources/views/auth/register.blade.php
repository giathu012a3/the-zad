<x-guest-layout>
    <div class="mx-auto w-full max-w-md rounded-[26px] bg-white p-8 shadow-[0_2px_16px_rgba(15,23,42,0.06)]">
        <div class="mb-6 text-center space-y-3">
            <div class="flex justify-center">
                <x-authentication-card-logo />
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-zad-ink">Tạo tài khoản</h1>
            <p class="text-sm text-zad-muted">Đăng ký thành viên để mua sắm và theo dõi đơn hàng.</p>
        </div>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-zad-ink mb-1">Họ và tên</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       class="w-full rounded-xl border border-zad-border bg-zad-frame/70 px-3.5 py-2.5 text-sm text-zad-ink focus:border-zad-teal focus:bg-white focus:ring-0">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-zad-ink mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                       class="w-full rounded-xl border border-zad-border bg-zad-frame/70 px-3.5 py-2.5 text-sm text-zad-ink focus:border-zad-teal focus:bg-white focus:ring-0">
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-zad-ink mb-1">Số điện thoại</label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                       class="w-full rounded-xl border border-zad-border bg-zad-frame/70 px-3.5 py-2.5 text-sm text-zad-ink focus:border-zad-teal focus:bg-white focus:ring-0">
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-zad-ink mb-1">Địa chỉ giao hàng</label>
                <input id="address" type="text" name="address" value="{{ old('address') }}" autocomplete="street-address"
                       class="w-full rounded-xl border border-zad-border bg-zad-frame/70 px-3.5 py-2.5 text-sm text-zad-ink focus:border-zad-teal focus:bg-white focus:ring-0">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-zad-ink mb-1">Mật khẩu</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                       class="w-full rounded-xl border border-zad-border bg-zad-frame/70 px-3.5 py-2.5 text-sm text-zad-ink focus:border-zad-teal focus:bg-white focus:ring-0">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-zad-ink mb-1">Xác nhận mật khẩu</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                       class="w-full rounded-xl border border-zad-border bg-zad-frame/70 px-3.5 py-2.5 text-sm text-zad-ink focus:border-zad-teal focus:bg-white focus:ring-0">
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <label for="terms" class="flex items-start gap-2 text-xs text-zad-muted">
                    <input type="checkbox" name="terms" id="terms" required class="mt-0.5 rounded border-zad-border text-zad-teal focus:ring-zad-teal">
                    <span>
                        Tôi đồng ý với
                        <a target="_blank" href="{{ route('terms.show') }}" class="text-zad-teal underline">Điều khoản dịch vụ</a>
                        và
                        <a target="_blank" href="{{ route('policy.show') }}" class="text-zad-teal underline">Chính sách bảo mật</a>.
                    </span>
                </label>
            @endif

            <button type="submit" class="w-full rounded-full bg-zad-ink px-4 py-3 text-sm font-semibold text-white hover:bg-zad-teal transition-colors">
                Đăng ký tài khoản
            </button>

            <p class="text-center text-sm text-zad-muted pt-2">
                Đã có tài khoản?
                <a href="{{ route('login') }}" class="font-semibold text-zad-teal hover:underline">Đăng nhập</a>
            </p>
        </form>
    </div>
</x-guest-layout>
