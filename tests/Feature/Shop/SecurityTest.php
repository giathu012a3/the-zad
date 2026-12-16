<?php

namespace Tests\Feature\Shop;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role = '0'): User
    {
        $user = User::factory()->create([
            'phone' => '0901234567',
            'address' => 'TP. Hồ Chí Minh',
        ]);
        $user->usertype = $role;
        $user->save();

        return $user;
    }

    public function test_state_changing_routes_reject_get_requests(): void
    {
        $admin = $this->makeUser('1');

        $this->actingAs($admin)->get('/cart/1')->assertStatus(405);
        $this->actingAs($admin)->get('/orders/cash')->assertStatus(405);
        $this->actingAs($admin)->get('/orders/1/cancel')->assertStatus(405);
        $this->actingAs($admin)->get('/admin/categories/1')->assertStatus(405);
        $this->actingAs($admin)->get('/admin/products/1')->assertStatus(405);
        $this->actingAs($admin)->get('/admin/orders/1/delivered')->assertStatus(405);
        $this->actingAs($admin)->get('/admin/users/1')->assertStatus(405);
        $this->actingAs($admin)->get('/admin/users/1/role')->assertStatus(405);
        $this->actingAs($admin)->get('/admin/comments/1')->assertStatus(405);
        $this->actingAs($admin)->get('/admin/product-comments/1')->assertStatus(405);
    }

    public function test_user_cannot_delete_another_users_cart_item(): void
    {
        $owner = $this->makeUser('0');
        $attacker = $this->makeUser('0');

        $product = Product::create([
            'title' => 'Áo Linen The Zad',
            'description' => 'Mô tả',
            'category' => 'Thời trang',
            'quantity' => 10,
            'price' => 500000,
        ]);

        $cart = Cart::create([
            'user_id' => $owner->id,
            'product_id' => $product->id,
            'product_title' => $product->title,
            'quantity' => 1,
            'price' => 500000,
        ]);

        $this->actingAs($attacker)
            ->delete(route('cart.remove', $cart->id))
            ->assertNotFound();

        $this->assertDatabaseHas('carts', ['id' => $cart->id]);
    }

    public function test_user_cannot_cancel_another_users_order(): void
    {
        $owner = $this->makeUser('0');
        $attacker = $this->makeUser('0');

        $product = Product::create([
            'title' => 'Tai Nghe Z1',
            'description' => 'Mô tả',
            'category' => 'Điện tử',
            'quantity' => 5,
            'price' => 1200000,
        ]);

        $order = Order::create([
            'user_id' => $owner->id,
            'product_id' => $product->id,
            'product_title' => $product->title,
            'quantity' => 1,
            'price' => 1200000,
            'payment_status' => Order::PAYMENT_COD,
            'delivery_status' => Order::STATUS_PENDING,
        ]);

        $this->actingAs($attacker)
            ->patch(route('order.cancel', $order->id))
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'delivery_status' => Order::STATUS_PENDING,
        ]);
        $this->assertSame(5, $product->fresh()->quantity);
    }

    public function test_non_admin_receives_403_on_admin_routes(): void
    {
        $user = $this->makeUser('0');

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.order.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_svg_upload_is_rejected_on_product_store(): void
    {
        $admin = $this->makeUser('1');
        Category::create(['category_name' => 'Thời trang']);

        $svgFile = UploadedFile::fake()->create('xss.svg', 10, 'image/svg+xml');

        $response = $this->actingAs($admin)->post(route('admin.product.store'), [
            'title' => 'Sản phẩm test',
            'description' => 'Mô tả hợp lệ',
            'price' => 250000,
            'quantity' => 5,
            'category' => 'Thời trang',
            'image' => $svgFile,
        ]);

        $response->assertSessionHasErrors('image');
        $this->assertDatabaseCount('products', 0);
    }

    public function test_admin_cannot_delete_or_demote_self(): void
    {
        $admin = $this->makeUser('1');

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin->id))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'usertype' => '1']);

        $this->actingAs($admin)
            ->patch(route('admin.users.change_role', $admin->id))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'usertype' => '1']);
    }

    public function test_send_order_email_rejects_javascript_url(): void
    {
        $admin = $this->makeUser('1');
        $buyer = $this->makeUser('0');

        $order = Order::create([
            'user_id' => $buyer->id,
            'email' => $buyer->email,
            'product_id' => 1,
            'product_title' => 'Áo khoác',
            'quantity' => 1,
            'price' => 450000,
            'payment_status' => Order::PAYMENT_COD,
            'delivery_status' => Order::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.order.email.send', $order->id), [
                'greeting' => 'Xin chào',
                'firstline' => 'Đơn hàng',
                'body' => 'Nội dung thông báo',
                'button' => 'Mở',
                'url' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('url');
    }

    public function test_security_headers_are_present_on_web_responses(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }
}
