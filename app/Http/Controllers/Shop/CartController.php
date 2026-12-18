<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCartRequest;
use App\Models\Product;
use App\Services\CartService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function store(StoreCartRequest $request, $id)
    {
        try {
            $product = Product::findOrFail($id);
            $user = Auth::user();
            $this->cartService->add($product, $user, $request->quantity);

            if ($request->expectsJson()) {
                return response()->json(array_merge(
                    ['ok' => true, 'message' => 'Đã thêm "' . $product->title . '" vào giỏ hàng'],
                    $this->cartService->summarize($user)
                ));
            }

            return redirect()->back()->with('message', 'Đã thêm sản phẩm vào giỏ hàng');
        } catch (Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
            }

            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show()
    {
        $cart = $this->cartService->getCartForUser(Auth::user());

        return view('home.show_cart', compact('cart'));
    }

    public function update(StoreCartRequest $request, $id)
    {
        try {
            $user = Auth::user();
            $this->cartService->updateQuantity($user, (int) $id, (int) $request->quantity);

            if ($request->expectsJson()) {
                return response()->json(array_merge(
                    [
                        'ok' => true,
                        'message' => 'Đã cập nhật số lượng giỏ hàng.',
                        'item_id' => (int) $id,
                        'quantity' => (int) $request->quantity,
                    ],
                    $this->cartService->summarize($user, (int) $id)
                ));
            }

            return redirect()->back()->with('message', 'Đã cập nhật số lượng giỏ hàng.');
        } catch (Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
            }

            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy(Request $request, $id)
    {
        $user = Auth::user();
        $this->cartService->remove($user, (int) $id);

        if ($request->expectsJson()) {
            return response()->json(array_merge(
                [
                    'ok' => true,
                    'message' => 'Đã xóa sản phẩm khỏi giỏ hàng.',
                    'item_id' => (int) $id,
                ],
                $this->cartService->summarize($user)
            ));
        }

        return redirect()->back()->with('message', 'Đã xóa sản phẩm khỏi giỏ hàng');
    }
}
