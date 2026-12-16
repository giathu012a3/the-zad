<div align="center">
  <img src="public/images/brand/the-zad-lockup-color.svg" alt="The Zad — Logo TZ Giao Thoa" height="52">
  <p>Nền tảng thương mại điện tử Laravel 9 · Nhận diện <strong>TZ Giao Thoa</strong> · Giao diện Mobile-First Qiaomu UI</p>
</div>

---

## Demo trực quan

<p align="center">
  <img src="docs/demo/the-zad-demo.gif" alt="Video walkthrough các luồng chính The Zad trên Desktop và Mobile" width="100%">
</p>

- **Video walkthrough đầy đủ 5 luồng chính (1280×720 16:9 WebM · 37,1 giây · 2,22 MB):** [docs/demo/the-zad-demo.webm](docs/demo/the-zad-demo.webm)
  1. **Khám phá & Tìm kiếm**: Storefront Qiaomu UI, thẻ dịch vụ chuyển động, Bento Grid và lọc từ khóa (`Linen`).
  2. **Giỏ hàng AJAX & Thanh toán VNĐ**: Thêm sản phẩm và tăng/giảm số lượng qua `PATCH /cart` không tải lại trang (cập nhật badge & toast live), trang Stripe.js v3 đối soát giá phía server và đặt hàng COD.
  3. **Trung tâm tài khoản The Zad**: Bố cục chia tab (`Thông tin cá nhân`, `Mật khẩu & Bảo mật`, `Thiết bị đăng nhập`, `Xóa tài khoản`), cho phép cập nhật SĐT và địa chỉ giao hàng mặc định.
  4. **Vận hành Admin Ledgerly**: Thống kê doanh thu loại trừ đơn hủy, duyệt giao hàng (`PATCH`), thêm sản phẩm 2 cột kèm xem trước ảnh live.
  5. **Mobile-First `390×844`**: Danh mục cuộn ngang không tràn màn hình, drawer điều hướng toàn chiều cao và giao diện tài khoản dạng pill.

<table>
  <tr>
    <td width="60%">
      <strong>Storefront Desktop (1280×800)</strong><br>
      <img src="docs/demo/desktop-storefront.png" alt="Storefront Desktop The Zad">
    </td>
    <td width="40%">
      <strong>Mobile-First (390×844)</strong><br>
      <img src="docs/demo/mobile-storefront.png" alt="Mobile Storefront The Zad" width="260">
    </td>
  </tr>
  <tr>
    <td>
      <strong>Trung tâm tài khoản The Zad</strong><br>
      <img src="docs/demo/profile-hub.png" alt="Trang tài khoản The Zad">
    </td>
    <td>
      <strong>Admin Dashboard (Ledgerly)</strong><br>
      <img src="docs/demo/admin-dashboard.png" alt="Ledgerly Admin Dashboard The Zad">
    </td>
  </tr>
</table>

---

## Tính năng & Bảo mật cốt lõi

- **Giao diện đồng bộ & Trải nghiệm mượt**: Tailwind CSS 3 CLI + esbuild (`Be Vietnam Pro`, `JetBrains Mono` `tabular-nums`), toàn bộ thao tác giỏ hàng chạy AJAX progressive enhancement không reload trang.
- **Tài khoản & Mua sắm trọn vẹn**: Trang hồ sơ (`/user/profile`) đồng bộ thiết kế The Zad, quản lý trực tiếp họ tên, email, số điện thoại, địa chỉ nhận hàng, đổi mật khẩu, bảo mật 2 lớp và phiên đăng nhập.
- **Chống thao túng giá (Server-Side Pricing)**: Thanh toán Stripe (`GET/POST /checkout/stripe`) tính tổng tiền VNĐ trực tiếp từ giỏ hàng và giá sản phẩm trên server trước khi gọi Stripe.js v3, loại bỏ tham số giá qua URL.
- **Chống IDOR & CSRF**: Toàn bộ route thay đổi trạng thái dùng `POST` / `PATCH` / `DELETE` kèm `@csrf`; `CartService` và `OrderService` luôn khóa truy vấn theo `user_id` người dùng đang đăng nhập.
- **Toàn vẹn tồn kho nguyên tử**: `OrderService::createFromCart` và `cancel` chạy trong `DB::transaction` với `lockForUpdate()` để tránh âm kho khi đặt song song và chặn hủy lặp lại đơn đã xử lý.
- **An toàn tải tệp & Quản trị**: Chặn upload `.svg` (Stored XSS), đổi tên file bằng UUID theo MIME thực tế, tự dọn ảnh cũ không còn dùng và chặn Admin tự xóa hoặc hạ quyền chính mình / Admin cuối cùng.

---

## Tùy biến thương hiệu nhanh

Thông tin nhận diện được tập trung tại một nguồn duy nhất để sửa một lần là ăn toàn site:

- Đổi tên thương hiệu, slogan, email, địa chỉ showroom, ảnh bìa hoặc favicon tại [`config/brand.php`](config/brand.php) (dùng chung cho [`<x-head-meta>`](resources/views/components/head-meta.blade.php), [`<x-application-logo>`](resources/views/components/application-logo.blade.php) và các layout `shop`, `admin`, `guest`, `app`, hóa đơn PDF).
- Đổi biểu tượng SVG chữ lồng 1 nơi tại [`resources/views/components/application-mark.blade.php`](resources/views/components/application-mark.blade.php).

---

## Cấu trúc chính

```text
app/
├── Actions/Fortify/        # Tạo tài khoản & cập nhật hồ sơ (kèm phone, address)
├── Http/Controllers/
│   ├── Admin/              # Dashboard, đơn hàng, sản phẩm, danh mục, tài khoản, bình luận
│   └── Shop/               # Trang chủ, sản phẩm, giỏ hàng AJAX, đặt hàng, bình luận
├── Http/Requests/          # FormRequest kiểm tra dữ liệu đầu vào
├── Models/                 # Quan hệ, scopes & giá hiệu lực VNĐ
└── Services/               # CartService, OrderService (atomic lock), StripeService
config/
└── brand.php               # Cấu hình thương hiệu & metadata dùng chung
resources/views/
├── components/             # head-meta, application-logo, form/button/modal UI
├── layouts/                # shop, admin, guest, app
├── home/                   # Storefront, chi tiết SP, giỏ hàng, Stripe, đơn hàng
├── profile/                # Trung tâm tài khoản chia tab
└── admin/                  # Giao diện quản trị & mẫu xuất hóa đơn PDF
```

---

## Công nghệ & Tự động hóa

- **Backend**: PHP 8.2+ / 8.4, Laravel 9, Jetstream & Fortify, DomPDF, Stripe PHP SDK
- **Frontend**: Tailwind CSS 3 CLI, Alpine.js, esbuild
- **Database**: MySQL 8 (production) · SQLite (local/CI)
- **GitHub Actions**:
  - [`.github/workflows/ci.yml`](.github/workflows/ci.yml): Chạy tự động bộ kiểm thử PHPUnit (`53 tests, 146 assertions`, `4 skipped` cho các tính năng tùy chọn mặc định của Jetstream).
  - [`.github/workflows/daily-release.yml`](.github/workflows/daily-release.yml): Tự động phát hành mỗi ngày (`02:00 UTC` / `09:00` giờ Việt Nam) từng lô commit theo lộ trình độ khó (`Release-Day: 01..15`, tối thiểu 1 commit/ngày) từ nhánh `release/the-zad-7day` sang `main`.

---

## Cài đặt local

1. **Cài đặt thư viện**
   ```bash
   composer install
   npm install
   ```

2. **Cấu hình môi trường**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Cập nhật kết nối CSDL trong `.env` (SQLite hoặc MySQL) và thêm `STRIPE_KEY`, `STRIPE_SECRET` khi kiểm thử thanh toán thẻ.

3. **Khởi tạo cơ sở dữ liệu & dữ liệu mẫu**
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Biên dịch giao diện & khởi chạy**
   ```bash
   npm run prod
   php artisan serve
   ```

5. **Chạy kiểm thử tự động**
   ```bash
   php artisan test
   ```

---

## Tài khoản mẫu sau khi seed

| Vai trò | Email | Mật khẩu |
| :--- | :--- | :--- |
| **Admin** | `admin@gmail.com` | `12345678` |
| **Khách hàng** | `user1@gmail.com` | `12345678` |
