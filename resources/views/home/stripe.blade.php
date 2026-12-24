@extends('layouts.shop')

@section('title', 'Thanh toán bằng thẻ — The Zad')

@section('content')
<div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8 pb-16 space-y-6">
    <div class="pt-4 border-b border-zad-border pb-6">
        <h1 class="text-3xl font-extrabold tracking-[-0.02em] text-zad-ink">Thanh toán bằng thẻ.</h1>
        <p class="mt-1 text-sm text-zad-muted">Hỗ trợ thẻ Visa, Mastercard và JCB. Thông tin thẻ được mã hóa bảo mật.</p>
    </div>

    <div class="rounded-[26px] bg-white p-6 sm:p-8 shadow-[0_2px_12px_rgba(15,23,42,0.05)] space-y-6">
        <div class="rounded-2xl bg-zad-frame p-4 flex items-center justify-between">
            <span class="text-sm font-medium text-zad-muted">Tổng thanh toán</span>
            <span class="font-mono text-2xl font-bold text-zad-ink tabular-nums">@vnd($totalprice)</span>
        </div>

        @if (empty($stripeKey))
            <div role="alert" class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900 space-y-3">
                <p class="font-bold">Thanh toán thẻ hiện đang tạm bảo trì</p>
                <p>Bạn vui lòng quay lại giỏ hàng để chọn thanh toán khi nhận hàng (COD) hoặc thử lại sau.</p>
                <a href="{{ route('cart.show') }}" class="inline-block rounded-full bg-zad-ink px-5 py-2 text-xs font-semibold text-white">Quay lại giỏ hàng</a>
            </div>
        @else
            <form action="{{ route('stripe.post') }}" method="POST" id="payment-form" class="space-y-5">
                @csrf
                <div>
                    <label for="card-element" class="block text-sm font-semibold text-zad-ink mb-2">
                        Thông tin thẻ tín dụng / ghi nợ
                    </label>
                    <div id="card-element" class="rounded-2xl border border-zad-border bg-zad-frame/70 px-4 py-3.5"></div>
                    <div id="card-errors" class="mt-2 text-xs font-medium text-zad-accent" role="alert"></div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit" id="submit-btn" class="flex-1 rounded-full bg-zad-ink px-6 py-3.5 text-sm font-semibold text-white hover:bg-zad-teal transition-colors">
                        Xác nhận thanh toán @vnd($totalprice)
                    </button>
                    <a href="{{ route('cart.show') }}" class="rounded-full border border-zad-border px-5 py-3.5 text-sm font-medium text-zad-muted hover:text-zad-ink">
                        Hủy
                    </a>
                </div>
            </form>

            <script src="https://js.stripe.com/v3/"></script>
            <script>
                (function () {
                    var stripe = Stripe(@json($stripeKey));
                    var elements = stripe.elements();
                    var card = elements.create('card', { hidePostalCode: true });
                    card.mount('#card-element');

                    var form = document.getElementById('payment-form');
                    var errorEl = document.getElementById('card-errors');
                    var submitBtn = document.getElementById('submit-btn');

                    card.on('change', function (event) {
                        errorEl.textContent = event.error ? event.error.message : '';
                    });

                    form.addEventListener('submit', function (event) {
                        event.preventDefault();
                        submitBtn.disabled = true;
                        stripe.createToken(card).then(function (result) {
                            if (result.error) {
                                errorEl.textContent = result.error.message;
                                submitBtn.disabled = false;
                            } else {
                                var input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = 'stripeToken';
                                input.value = result.token.id;
                                form.appendChild(input);
                                form.submit();
                            }
                        });
                    });
                })();
            </script>
        @endif
    </div>
</div>
@endsection
