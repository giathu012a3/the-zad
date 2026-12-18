<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Exception;

class CartService
{
    public function add(Product $product, User $user, int $quantity): Cart
    {
        if ($quantity < 1) {
            throw new Exception('Số lượng sản phẩm tối thiểu là 1.');
        }

        if ($product->quantity < 1) {
            throw new Exception('Sản phẩm này hiện đã hết hàng.');
        }

        $existingCart = Cart::where('product_id', $product->id)
            ->where('user_id', $user->id)
            ->first();

        $newQty = ($existingCart ? $existingCart->quantity : 0) + $quantity;

        if ($newQty > $product->quantity) {
            throw new Exception("Số lượng vượt quá tồn kho (hiện còn {$product->quantity} sản phẩm).");
        }

        $unitPrice = $product->effectivePrice();

        if ($existingCart) {
            $existingCart->quantity = $newQty;
            $existingCart->price = $unitPrice * $newQty;
            $existingCart->save();
            return $existingCart;
        }

        return Cart::create([
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
            'user_id' => $user->id,
            'product_title' => $product->title,
            'product_id' => $product->id,
            'price' => $unitPrice * $quantity,
            'image' => $product->image,
            'quantity' => $quantity,
        ]);
    }

    public function updateQuantity(User $user, int $cartId, int $quantity): Cart
    {
        if ($quantity < 1) {
            throw new Exception('Số lượng sản phẩm tối thiểu là 1.');
        }

        $cart = Cart::with('product')
            ->where('id', $cartId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        if ($cart->product && $quantity > $cart->product->quantity) {
            throw new Exception("Số lượng vượt quá tồn kho (hiện còn {$cart->product->quantity} sản phẩm).");
        }

        $unitPrice = $cart->product ? $cart->product->effectivePrice() : (int) round($cart->price / max(1, $cart->quantity));
        $cart->quantity = $quantity;
        $cart->price = $unitPrice * $quantity;
        $cart->save();

        return $cart;
    }

    public function remove(User $user, int $cartId): bool
    {
        $cart = Cart::where('id', $cartId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return (bool) $cart->delete();
    }

    public function getCartForUser(User $user)
    {
        return Cart::with('product')->where('user_id', $user->id)->get();
    }

    public function calculateTotal(User $user): int
    {
        return $this->summarize($user)['cart_total'];
    }

    public function summarize(User $user, ?int $itemId = null): array
    {
        $items = $this->getCartForUser($user);
        $count = 0;
        $total = 0;
        $lineTotal = null;

        foreach ($items as $item) {
            $qty = (int) $item->quantity;
            $line = $item->product
                ? $item->product->effectivePrice() * $qty
                : (int) $item->price;
            $count += $qty;
            $total += $line;

            if ($itemId !== null && (int) $item->id === $itemId) {
                $lineTotal = $line;
            }
        }

        return [
            'cart_count' => $count,
            'cart_total' => $total,
            'line_total' => $lineTotal,
        ];
    }
}
