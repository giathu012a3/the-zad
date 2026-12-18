<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function validateCartStock(User $user): int
    {
        $cartItems = Cart::with('product')->where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            throw new Exception('Giỏ hàng của bạn đang trống.');
        }

        $total = 0;
        foreach ($cartItems as $item) {
            if (!$item->product) {
                throw new Exception("Sản phẩm '{$item->product_title}' không còn tồn tại.");
            }
            if ($item->product->quantity < $item->quantity) {
                throw new Exception("Sản phẩm '{$item->product->title}' chỉ còn {$item->product->quantity} sản phẩm trong kho.");
            }
            $total += $item->product->effectivePrice() * $item->quantity;
        }

        return (int) $total;
    }

    public function createFromCart(User $user, string $paymentStatus): void
    {
        DB::transaction(function () use ($user, $paymentStatus) {
            $cartItems = Cart::where('user_id', $user->id)->lockForUpdate()->get();

            if ($cartItems->isEmpty()) {
                throw new Exception('Giỏ hàng của bạn đang trống.');
            }

            foreach ($cartItems as $item) {
                $product = Product::where('id', $item->product_id)->lockForUpdate()->first();

                if (!$product) {
                    throw new Exception("Sản phẩm '{$item->product_title}' không còn tồn tại.");
                }

                if ($product->quantity < $item->quantity) {
                    throw new Exception("Sản phẩm '{$product->title}' chỉ còn {$product->quantity} sản phẩm trong kho.");
                }

                $authoritativeLineTotal = $product->effectivePrice() * $item->quantity;

                Order::create([
                    'name' => $item->name ?: $user->name,
                    'email' => $item->email ?: $user->email,
                    'phone' => $item->phone ?: $user->phone,
                    'address' => $item->address ?: $user->address,
                    'user_id' => $user->id,
                    'product_title' => $product->title,
                    'price' => $authoritativeLineTotal,
                    'quantity' => $item->quantity,
                    'image' => $product->image,
                    'product_id' => $product->id,
                    'payment_status' => $paymentStatus,
                    'delivery_status' => Order::STATUS_PENDING,
                ]);

                $product->decrement('quantity', $item->quantity);
                $item->delete();
            }
        });
    }

    public function cancel(User $user, int $orderId): bool
    {
        return DB::transaction(function () use ($user, $orderId) {
            $order = Order::where('id', $orderId)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->delivery_status !== Order::STATUS_PENDING) {
                throw new Exception('Chỉ có thể hủy đơn hàng đang xử lý.');
            }

            $product = Product::where('id', $order->product_id)->lockForUpdate()->first();
            if ($product) {
                $product->increment('quantity', $order->quantity);
            }

            $order->delivery_status = Order::STATUS_CANCELLED;
            return $order->save();
        });
    }
}
