<?php

namespace App\Services;

use Exception;
use Stripe\Charge;
use Stripe\Stripe;

class StripeService
{
    public function charge(int $amountVnd, string $token, string $description = 'Thanh toán đơn hàng The Zad')
    {
        $stripeSecret = config('services.stripe.secret');
        if (empty($stripeSecret)) {
            throw new Exception('Chưa cấu hình STRIPE_SECRET trong hệ thống.');
        }

        if ($amountVnd < 15000) {
            throw new Exception('Giá trị thanh toán trực tuyến tối thiểu là 15.000 ₫.');
        }

        if (trim($token) === '') {
            throw new Exception('Token thanh toán không hợp lệ.');
        }

        Stripe::setApiKey($stripeSecret);

        return Charge::create([
            'amount' => $amountVnd,
            'currency' => 'vnd',
            'source' => $token,
            'description' => $description,
        ]);
    }
}
