<?php

namespace Tests\Feature\Shop;

use App\Models\Category;
use App\Models\Comment_product;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class StorefrontAndAdminTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->usertype = '1';
        $admin->save();

        return $admin;
    }

    public function test_home_page_renders_the_zad_storefront(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('The Zad');
    }

    public function test_product_details_shows_only_comments_for_that_product(): void
    {
        $user = User::factory()->create();
        $p1 = Product::create([
            'title' => 'Sản phẩm A',
            'description' => 'Mô tả A',
            'category' => 'Thời trang',
            'quantity' => 5,
            'price' => 300000,
        ]);
        $p2 = Product::create([
            'title' => 'Sản phẩm B',
            'description' => 'Mô tả B',
            'category' => 'Thời trang',
            'quantity' => 5,
            'price' => 400000,
        ]);

        Comment_product::create([
            'user_id' => $user->id,
            'name' => 'Người mua A',
            'product_id' => $p1->id,
            'comments' => 'BÌNH LUẬN RIÊNG CHO SẢN PHẨM A',
        ]);

        Comment_product::create([
            'user_id' => $user->id,
            'name' => 'Người mua B',
            'product_id' => $p2->id,
            'comments' => 'BÌNH LUẬN BÍ MẬT CỦA SẢN PHẨM B',
        ]);

        $this->get(route('products.details', $p1->id))
            ->assertOk()
            ->assertSee('BÌNH LUẬN RIÊNG CHO SẢN PHẨM A')
            ->assertDontSee('BÌNH LUẬN BÍ MẬT CỦA SẢN PHẨM B');
    }

    public function test_admin_dashboard_revenue_excludes_cancelled_orders(): void
    {
        $admin = $this->makeAdmin();

        Order::create([
            'user_id' => $admin->id,
            'product_id' => 1,
            'product_title' => 'Đơn hợp lệ',
            'quantity' => 1,
            'price' => 600000,
            'payment_status' => Order::PAYMENT_PAID,
            'delivery_status' => Order::STATUS_DELIVERED,
        ]);

        Order::create([
            'user_id' => $admin->id,
            'product_id' => 2,
            'product_title' => 'Đơn đã hủy',
            'quantity' => 1,
            'price' => 9900000,
            'payment_status' => Order::PAYMENT_COD,
            'delivery_status' => Order::STATUS_CANCELLED,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('total_revenue', 600000)
            ->assertViewHas('total_cancelled', 1);
    }

    public function test_admin_can_manage_categories_products_and_cannot_deliver_cancelled_order(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.category.store'), ['category' => 'Phụ kiện'])
            ->assertRedirect();

        $category = Category::where('category_name', 'Phụ kiện')->firstOrFail();

        $image = UploadedFile::fake()->image('item.png', 200, 200);
        $this->actingAs($admin)
            ->post(route('admin.product.store'), [
                'title' => 'Túi đeo chéo The Zad',
                'description' => 'Vải canvas chống thấm',
                'price' => 450000,
                'dis_price' => 390000,
                'quantity' => 12,
                'category' => $category->category_name,
                'image' => $image,
            ])
            ->assertRedirect();

        $product = Product::where('title', 'Túi đeo chéo The Zad')->firstOrFail();
        $this->assertFileExists(public_path('product/' . $product->image));

        $this->actingAs($admin)
            ->delete(route('admin.product.destroy', $product->id))
            ->assertRedirect();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);

        $cancelledOrder = Order::create([
            'user_id' => $admin->id,
            'product_id' => 1,
            'product_title' => 'Đơn hủy',
            'quantity' => 1,
            'price' => 300000,
            'payment_status' => Order::PAYMENT_COD,
            'delivery_status' => Order::STATUS_CANCELLED,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.order.delivered', $cancelledOrder->id))
            ->assertSessionHas('error');

        $this->assertSame(Order::STATUS_CANCELLED, $cancelledOrder->fresh()->delivery_status);
    }

    public function test_authenticated_user_can_view_profile_page_without_route_errors(): void
    {
        $customer = User::factory()->create(['usertype' => '0']);
        $admin = User::factory()->create(['usertype' => '1']);

        $this->actingAs($customer)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee('THE ZAD')
            ->assertSee('Hồ sơ tài khoản')
            ->assertDontSee(route('admin.dashboard'));

        $this->actingAs($admin)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee(route('admin.dashboard'));
    }

    public function test_user_can_update_phone_and_address_from_profile_form(): void
    {
        $user = User::factory()->create([
            'name' => 'Khách cũ',
            'email' => 'khachcu@example.com',
            'phone' => null,
            'address' => null,
        ]);

        $this->actingAs($user);

        \Livewire\Livewire::test(\Laravel\Jetstream\Http\Livewire\UpdateProfileInformationForm::class)
            ->set('state', [
                'name' => 'Nguyễn Văn An',
                'email' => 'an.nguyen@example.com',
                'phone' => '0901234567',
                'address' => '12 Lê Lợi, Quận 1, TP.HCM',
            ])
            ->call('updateProfileInformation')
            ->assertHasNoErrors();

        $fresh = $user->fresh();
        $this->assertSame('Nguyễn Văn An', $fresh->name);
        $this->assertSame('an.nguyen@example.com', $fresh->email);
        $this->assertSame('0901234567', $fresh->phone);
        $this->assertSame('12 Lê Lợi, Quận 1, TP.HCM', $fresh->address);
    }
}
