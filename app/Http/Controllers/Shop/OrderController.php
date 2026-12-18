<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\StripeService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    protected $orderService;
    protected $stripeService;
    protected $cartService;

    public function __construct(
        OrderService $orderService,
        StripeService $stripeService,
        CartService $cartService
    ) {
        $this->orderService = $orderService;
        $this->stripeService = $stripeService;
        $this->cartService = $cartService;
    }

    public function cashOrder()
    {
        try {
            $this->orderService->createFromCart(Auth::user(), Order::PAYMENT_COD);
            return redirect()->route('order.show')->with('message', 'Chúng tôi đã nhận được đơn hàng của bạn và sẽ sớm liên hệ giao hàng.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function stripe()
    {
        $cart = $this->cartService->getCartForUser(Auth::user());
        $totalprice = $this->cartService->calculateTotal(Auth::user());

        if ($cart->isEmpty() || $totalprice <= 0) {
            return redirect()->route('cart.show')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        $stripeKey = config('services.stripe.key');

        return view('home.stripe', compact('cart', 'totalprice', 'stripeKey'));
    }

    public function stripePost(Request $request)
    {
        $request->validate([
            'stripeToken' => 'required|string',
        ], [
            'stripeToken.required' => 'Không nhận được mã xác thực thẻ thanh toán.',
        ]);

        try {
            $totalVnd = $this->orderService->validateCartStock(Auth::user());
            $this->stripeService->charge($totalVnd, $request->stripeToken);
            $this->orderService->createFromCart(Auth::user(), Order::PAYMENT_PAID);

            return redirect()->route('order.show')->with('success', 'Thanh toán thành công! Đơn hàng của bạn đang được xử lý.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function show()
    {
        $order = Order::forUser(Auth::id())->latest('id')->get();

        return view('home.order', compact('order'));
    }

    public function cancel($id)
    {
        try {
            $this->orderService->cancel(Auth::user(), (int) $id);
            return redirect()->back()->with('message', 'Đã hủy đơn hàng thành công');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
