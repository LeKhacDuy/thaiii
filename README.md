# BB Shop — Hàng Thái Lan Giá Rẻ

Website bán hàng tiêu dùng Thái Lan nhập khẩu. WordPress + WooCommerce, chạy ở
**chế độ trưng bày**: khách xem sản phẩm và giá, đặt hàng qua hotline hoặc Zalo,
không thanh toán trực tuyến.

## Nội dung kho mã nguồn

Kho này chỉ chứa phần **tự viết**. Mã nguồn của bên thứ ba (WordPress core,
WooCommerce, theme Astra) không được đưa vào — cài lại từ wordpress.org.

```
wp-content/themes/astra-child-hangthai/   Toàn bộ giao diện, tự viết bằng PHP
├── functions.php                         Nạp module, khai báo menu
├── header.php  footer.php                Đầu và chân trang
├── front-page.php                        Trang chủ
├── archive-product.php                   Trang danh mục và trang shop
├── single.php  page.php  search.php  404.php
├── woocommerce/content-single-product.php   Trang chi tiết sản phẩm
├── template-parts/product-card.php       Thẻ sản phẩm dùng chung
├── inc/
│   ├── helpers.php        Hàm dùng chung, bảng giá trị mặc định, icon SVG
│   ├── customizer.php     Tuỳ biến giao diện trong admin
│   ├── admin-fields.php   Ô nhập thêm trong trang quản trị
│   ├── catalog-mode.php   Tắt giỏ hàng và thanh toán
│   └── seo.php            Thẻ mô tả, Open Graph, dữ liệu có cấu trúc
├── assets/js/theme.js     Tab sản phẩm, menu danh mục
└── style.css              Toàn bộ CSS

docker-compose.yml    Môi trường phát triển tại máy
uploads.ini           Cấu hình PHP cho môi trường đó
```

## Chạy tại máy

```bash
cp .env.example .env     # rồi sửa mật khẩu trong .env
docker compose up -d
```

Mở http://localhost:8080

## Quản trị trong wp-admin

| Muốn làm gì | Vào đâu |
|---|---|
| Thêm, sửa, xoá sản phẩm và ảnh | Sản phẩm |
| Thêm, sửa danh mục | Sản phẩm › Danh mục |
| Hotline, Zalo, địa chỉ, giờ mở cửa | Giao diện › Tuỳ biến › Hàng Thái |
| Nội dung banner trang chủ | Giao diện › Tuỳ biến › Hàng Thái |
| Chọn danh mục cho 3 khối trang chủ | Giao diện › Tuỳ biến › Hàng Thái |
| Bật/tắt chế độ trưng bày | Giao diện › Tuỳ biến › Hàng Thái |
| Menu đầu trang và chân trang | Giao diện › Menu |
| Mô tả hiển thị trên Google | Ô riêng khi sửa từng trang |

Giao diện đọc mọi thứ từ database, không viết cứng trong code — thêm danh mục
trong admin là tự hiện ra sidebar, footer và thanh tìm nhanh.

## Lưu ý

- **Database không nằm trong kho này.** Sao lưu riêng, vì bản dump chứa email và
  mã băm mật khẩu người dùng.
- File `.env` chứa mật khẩu, không được đưa lên kho.
