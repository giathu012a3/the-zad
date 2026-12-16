<x-guest-layout>
    <div class="mx-auto w-full max-w-md rounded-[26px] bg-white p-8 shadow-[0_2px_16px_rgba(15,23,42,0.06)]">
        <div class="mb-6 text-center space-y-3">
            <div class="flex justify-center">
                <x-authentication-card-logo />
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-zad-ink">Đăng nhập</h1>
            <p class="text-sm text-zad-muted">Truy cập tài khoản mua sắm và đơn hàng của bạn.</p>
        </div>

        <x-validation-errors class="mb-4" />

        @if (session('status'))
            <div class="mb-4 rounded-2xl border border-zad-tealBorder bg-zad-tealSoft px-4 py-3 text-sm font-medium text-zad-teal">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-zad-ink mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="w-full rounded-xl border border-zad-border bg-zad-frame/70 px-3.5 py-2.5 text-sm text-zad-ink focus:border-zad-teal focus:bg-white focus:ring-0">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-zad-ink mb-1">Mật khẩu</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       class="w-full rounded-xl border border-zad-border bg-zad-frame/70 px-3.5 py-2.5 text-sm text-zad-ink focus:border-zad-teal focus:bg-white focus:ring-0">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label for="remember_me" class="inline-flex items-center gap-2 text-zad-muted">
                    <input id="remember_me" type="checkbox" name="remember" class="rounded border-zad-border text-zad-teal focus:ring-zad-teal">
                    <span>Ghi nhớ đăng nhập</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="font-medium text-zad-teal hover:underline">
                        Quên mật khẩu?
                    </a>
                @endif
            </div>

            <button type="submit" class="w-full rounded-full bg-zad-ink px-4 py-3 text-sm font-semibold text-white hover:bg-zad-teal transition-colors">
                Đăng nhập
            </button>

            <p class="text-center text-sm text-zad-muted pt-2">
                Chưa có tài khoản?
                <a href="{{ route('register') }}" class="font-semibold text-zad-teal hover:underline">Đăng ký ngay</a>
            </p>
        </form>
    </div>
</x-guest-layout>
