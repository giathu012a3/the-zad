<?php

namespace Tests\Feature\Shop;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\StripeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class CartAndOrderTest extends TestCase
{
    use RefreshDatabase;

    private function makeVerifiedUser(): User
    {
        $user = User::factory()->create([
            'phone' => '0909998888',
            'address' => 'Quận 1, TP. HCM',
        ]);
        $user->usertype = '0';
        $user->save();

        return $user;
    }

    public function test_cumulative_cart_add_cannot_exceed_product_stock(): void
    {
        $user = $this->makeVerifiedUser();
        $product = Product::create([
            'title' => 'Bình giữ nhiệt',
            'description' => 'Thép 304',
            'category' => 'Gia dụng',
            'quantity' => 5,
            'price' => 350000,
            'discount_price' => 290000,
        ]);

        $this->actingAs($user)
            ->post(route('cart.add', $product->id), ['quantity' => 3])
            ->assertRedirect();

        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 3,
            'price' => 870000,
        ]);

        $this->actingAs($user)
            ->post(route('cart.add', $product->id), ['quantity' => 3])
            ->assertRedirect();

        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 3,
        ]);
    }

    public function test_cart_quantity_update_enforces_stock_ceiling(): void
    {
        $user = $this->makeVerifiedUser();
        $product = Product::create([
            'title' => 'Đèn bàn Warm Desk',
            'description' => 'Ánh sáng ấm',
            'category' => 'Gia dụng',
            'quantity' => 4,
            'price' => 500000,
        ]);

        $cart = Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'product_title' => $product->title,
            'quantity' => 1,
            'price' => 500000,
        ]);

        $this->actingAs($user)
            ->patch(route('cart.update', $cart->id), ['quantity' => 10])
            ->assertSessionHas('error');

        $this->assertSame(1, $cart->fresh()->quantity);

        $this->actingAs($user)
            ->patch(route('cart.update', $cart->id), ['quantity' => 3])
            ->assertSessionHas('message');

        $this->assertSame(3, $cart->fresh()->quantity);
        $this->assertSame(1500000, $cart->fresh()->price);
    }

    public function test_cod_checkout_creates_order_with_server_price_and_decrements_stock(): void
    {
        $user = $this->makeVerifiedUser();
        $product = Product::create([
            'title' => 'Sơ mi Oxford',
            'description' => 'Cotton',
            'category' => 'Thời trang',
            'quantity' => 10,
            'price' => 500000,
            'discount_price' => 400000,
        ]);

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'product_title' => $product->title,
            'quantity' => 2,
            'price' => 1, // tampered cart row should be overridden by authoritative product price
        ]);

        $this->actingAs($user)
            ->post(route('order.cash'))
            ->assertRedirect(route('order.show'));

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 800000,
            'payment_status' => Order::PAYMENT_COD,
            'delivery_status' => Order::STATUS_PENDING,
        ]);
        $this->assertSame(8, $product->fresh()->quantity);
        $this->assertDatabaseCount('carts', 0);
    }

    public function test_checkout_fails_atomically_when_stock_is_insufficient(): void
    {
        $user = $this->makeVerifiedUser();
        $p1 = Product::create([
            'title' => 'Sản phẩm 1',
            'description' => 'Mô tả',
            'category' => 'Thời trang',
            'quantity' => 5,
            'price' => 100000,
        ]);
        $p2 = Product::create([
            'title' => 'Sản phẩm 2',
            'description' => 'Mô tả',
            'category' => 'Thời trang',
            'quantity' => 1,
            'price' => 200000,
        ]);

        Cart::create(['user_id' => $user->id, 'product_id' => $p1->id, 'product_title' => $p1->title, 'quantity' => 2, 'price' => 200000]);
        Cart::create(['user_id' => $user->id, 'product_id' => $p2->id, 'product_title' => $p2->title, 'quantity' => 3, 'price' => 600000]);

        $this->actingAs($user)
            ->post(route('order.cash'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(5, $p1->fresh()->quantity);
        $this->assertSame(1, $p2->fresh()->quantity);
    }

    public function test_canceling_pending_order_restores_stock_but_delivered_order_cannot_be_cancelled(): void
    {
        $user = $this->makeVerifiedUser();
        $product = Product::create([
            'title' => 'Balo 22L',
            'description' => 'Chống nước',
            'category' => 'Thể thao',
            'quantity' => 7,
            'price' => 750000,
        ]);

        $pendingOrder = Order::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'product_title' => $product->title,
            'quantity' => 2,
            'price' => 1500000,
            'payment_status' => Order::PAYMENT_COD,
            'delivery_status' => Order::STATUS_PENDING,
        ]);

        $deliveredOrder = Order::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'product_title' => $product->title,
            'quantity' => 3,
            'price' => 2250000,
            'payment_status' => Order::PAYMENT_PAID,
            'delivery_status' => Order::STATUS_DELIVERED,
        ]);

        $this->actingAs($user)
            ->patch(route('order.cancel', $pendingOrder->id))
            ->assertSessionHas('message');

        $this->assertSame(Order::STATUS_CANCELLED, $pendingOrder->fresh()->delivery_status);
        $this->assertSame(9, $product->fresh()->quantity);

        $this->actingAs($user)
            ->patch(route('order.cancel', $deliveredOrder->id))
            ->assertSessionHas('error');

        $this->assertSame(Order::STATUS_DELIVERED, $deliveredOrder->fresh()->delivery_status);
        $this->assertSame(9, $product->fresh()->quantity);
    }

    public function test_stripe_checkout_uses_server_calculated_vnd_total_only(): void
    {
        $user = $this->makeVerifiedUser();
        $product = Product::create([
            'title' => 'Bàn phím cơ 75%',
            'description' => 'Gõ êm',
            'category' => 'Điện tử',
            'quantity' => 6,
            'price' => 1500000,
            'discount_price' => 1250000,
        ]);

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'product_title' => $product->title,
            'quantity' => 2,
            'price' => 100, // stale/tampered cart price ignored
        ]);

        $mock = Mockery::mock(StripeService::class);
        $mock->shouldReceive('charge')
            ->once()
            ->with(2500000, 'tok_visa')
            ->andReturn((object) ['id' => 'ch_test_123']);
        $this->app->instance(StripeService::class, $mock);

        $this->actingAs($user)
            ->post(route('stripe.post'), ['stripeToken' => 'tok_visa'])
            ->assertRedirect(route('order.show'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 2500000,
            'payment_status' => Order::PAYMENT_PAID,
        ]);
        $this->assertSame(4, $product->fresh()->quantity);
        $this->assertDatabaseCount('carts', 0);
    }

    public function test_ajax_cart_endpoints_return_live_json_totals_without_redirects(): void
    {
        $product = Product::create([
            'title' => 'Đèn bàn nhôm',
            'description' => 'Ánh sáng ấm',
            'category' => 'Gia dụng',
            'quantity' => 5,
            'price' => 800000,
            'discount_price' => 700000,
        ]);

        // Unauthenticated AJAX receives 401 JSON instead of redirect
        $this->postJson(route('cart.add', $product->id), ['quantity' => 1])
            ->assertStatus(401);

        $user = $this->makeVerifiedUser();

        $this->actingAs($user)
            ->postJson(route('cart.add', $product->id), ['quantity' => 1])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'cart_count' => 1,
                'cart_total' => 700000,
            ]);

        $cart = Cart::where('user_id', $user->id)->firstOrFail();

        $this->actingAs($user)
            ->patchJson(route('cart.update', $cart->id), ['quantity' => 3])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'item_id' => $cart->id,
                'quantity' => 3,
                'line_total' => 2100000,
                'cart_count' => 3,
                'cart_total' => 2100000,
            ]);

        $this->actingAs($user)
            ->deleteJson(route('cart.remove', $cart->id))
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'item_id' => $cart->id,
                'cart_count' => 0,
                'cart_total' => 0,
            ]);
    }
}
