<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Order;
use App\Models\Product;
use App\Models\Reply;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Quản trị viên The Zad',
                'usertype' => '1',
                'password' => bcrypt('12345678'),
                'phone' => '0987654321',
                'address' => 'Quận 1, TP. Hồ Chí Minh',
                'email_verified_at' => now(),
            ]
        );

        for ($i = 1; $i <= 5; $i++) {
            User::firstOrCreate(
                ['email' => 'user' . $i . '@gmail.com'],
                [
                    'name' => 'Khách hàng ' . $i,
                    'usertype' => '0',
                    'password' => bcrypt('12345678'),
                    'phone' => '091234567' . $i,
                    'address' => 'Số ' . ($i * 12) . ' Nguyễn Huệ, TP. Hồ Chí Minh',
                    'email_verified_at' => now(),
                ]
            );
        }

        $categories = ['Thời trang', 'Điện tử', 'Gia dụng', 'Thể thao'];
        foreach ($categories as $name) {
            Category::firstOrCreate(['category_name' => $name]);
        }

        $catalog = [
            ['title' => 'Áo Khoác Linen Minimal The Zad', 'category' => 'Thời trang', 'price' => 890000, 'discount_price' => 690000, 'image' => 'zad-fashion-jacket.jpg'],
            ['title' => 'Sơ Mi Oxford Cổ Trụ', 'category' => 'Thời trang', 'price' => 520000, 'discount_price' => null, 'image' => 'zad-fashion-shirt.jpg'],
            ['title' => 'Tai Nghe Không Dây Studio Z1', 'category' => 'Điện tử', 'price' => 1850000, 'discount_price' => 1490000, 'image' => 'zad-tech-headphones.jpg'],
            ['title' => 'Bàn Phím Cơ CNC 75% The Zad', 'category' => 'Điện tử', 'price' => 1650000, 'discount_price' => 1390000, 'image' => 'zad-tech-keyboard.jpg'],
            ['title' => 'Bộ Ấm Trà Gốm Thủ Công', 'category' => 'Gia dụng', 'price' => 1120000, 'discount_price' => 920000, 'image' => 'zad-home-teaset.jpg'],
            ['title' => 'Đèn Bàn Nhôm Kiến Trúc Warm Desk', 'category' => 'Gia dụng', 'price' => 760000, 'discount_price' => null, 'image' => 'zad-home-lamp.jpg'],
            ['title' => 'Balo Đô Thị Chống Nước 22L', 'category' => 'Thể thao', 'price' => 950000, 'discount_price' => 790000, 'image' => 'zad-sport-backpack.jpg'],
            ['title' => 'Áo Khoác Linen Phiên Bản Khaki', 'category' => 'Thời trang', 'price' => 940000, 'discount_price' => 780000, 'image' => 'zad-fashion-jacket.jpg'],
            ['title' => 'Tai Nghe Kiểm Âm Studio Reference', 'category' => 'Điện tử', 'price' => 2250000, 'discount_price' => null, 'image' => 'zad-tech-headphones.jpg'],
            ['title' => 'Bộ Ấm Trà Khay Gỗ Tần Bì', 'category' => 'Gia dụng', 'price' => 1290000, 'discount_price' => 1090000, 'image' => 'zad-home-teaset.jpg'],
        ];

        foreach ($catalog as $item) {
            Product::firstOrCreate(
                ['title' => $item['title']],
                [
                    'description' => $item['title'] . ' — Thiết kế tối giản, chất liệu tuyển chọn và hoàn thiện chuẩn mực tại The Zad.',
                    'image' => $item['image'],
                    'category' => $item['category'],
                    'quantity' => rand(15, 60),
                    'price' => $item['price'],
                    'discount_price' => $item['discount_price'],
                ]
            );
        }

        $demoUser = User::where('email', 'user1@gmail.com')->first();
        $firstProduct = Product::first();
        $secondProduct = Product::skip(2)->first();
        if ($demoUser && $firstProduct && Order::count() === 0) {
            Order::create([
                'user_id' => $demoUser->id,
                'name' => $demoUser->name,
                'email' => $demoUser->email,
                'phone' => $demoUser->phone,
                'address' => $demoUser->address,
                'product_id' => $firstProduct->id,
                'product_title' => $firstProduct->title,
                'image' => $firstProduct->image,
                'quantity' => 1,
                'price' => $firstProduct->effectivePrice(),
                'payment_status' => Order::PAYMENT_COD,
                'delivery_status' => Order::STATUS_PENDING,
            ]);

            if ($secondProduct) {
                Order::create([
                    'user_id' => $demoUser->id,
                    'name' => $demoUser->name,
                    'email' => $demoUser->email,
                    'phone' => $demoUser->phone,
                    'address' => $demoUser->address,
                    'product_id' => $secondProduct->id,
                    'product_title' => $secondProduct->title,
                    'image' => $secondProduct->image,
                    'quantity' => 1,
                    'price' => $secondProduct->effectivePrice(),
                    'payment_status' => Order::PAYMENT_PAID,
                    'delivery_status' => Order::STATUS_DELIVERED,
                ]);
            }
        }

        $adminUser = User::where('email', 'admin@gmail.com')->first();
        if ($demoUser && $adminUser && Comment::count() === 0) {
            $q1 = Comment::create([
                'user_id' => $demoUser->id,
                'name' => 'Minh Anh',
                'comments' => 'Áo khoác Linen có bị nhăn nhiều sau khi giặt máy không shop, cao 1m72 nặng 65kg mặc size nào thoải mái?',
            ]);
            Reply::create([
                'comments_id' => $q1->id,
                'user_id' => $adminUser->id,
                'name' => 'The Zad',
                'reyly' => 'Chào Minh Anh, vải linen đã qua xử lý làm mềm nên rất ít nhăn; với chiều cao cân nặng trên bạn chọn size L mặc vừa vai và thoáng nhé.',
            ]);

            $q2 = Comment::create([
                'user_id' => $demoUser->id,
                'name' => 'Quốc Bảo',
                'comments' => 'Mình đặt đơn ra Hà Nội khoảng mấy ngày tới nơi và có được kiểm tra hàng trước khi thanh toán COD không?',
            ]);
            Reply::create([
                'comments_id' => $q2->id,
                'user_id' => $adminUser->id,
                'name' => 'The Zad',
                'reyly' => 'Chào Quốc Bảo, đơn đi Hà Nội thường nhận sau 2–3 ngày làm việc và bạn hoàn toàn được mở kiểm tra ngoại quan sản phẩm trước khi thanh toán COD.',
            ]);
        }
    }
}
