# Cấu hình máy chủ — BB Shop (hangthaigiare.com)

Thư mục này lưu những gì đang chạy trên VPS nhưng không nằm trong mã nguồn
WordPress. Mục đích: dựng lại được máy chủ nếu VPS hỏng.

## Máy chủ

| Hạng mục | Giá trị |
|---|---|
| IP | Không ghi ở đây — xem bảng điều khiển Vinahost |
| Hệ điều hành | Ubuntu, nginx + PHP 8.3-FPM + MariaDB 10.6 + Redis |
| Thư mục web | `/var/www/hangthaigiare` |
| Tên cơ sở dữ liệu | `bbshop` |
| Site thứ hai trên cùng máy | vngrouptourist.vn (Next.js, chạy bằng PM2, tên tiến trình `vngt-web`) |

## Các tệp trong thư mục này

| Tệp | Chép tới đâu trên máy chủ |
|---|---|
| `nginx/hangthaigiare.conf` | `/etc/nginx/sites-available/hangthaigiare` rồi tạo symlink sang `sites-enabled/` |
| `nginx/oneshield-log.conf` | `/etc/nginx/conf.d/oneshield-log.conf` (định dạng log mà file trên dùng) |
| `php-fpm/bbshop.conf` | `/etc/php/8.3/fpm/pool.d/bbshop.conf` |
| `sao-luu.sh` | `/usr/local/bin/sao-luu.sh` (nhớ `chmod +x`) |

Sửa 2 file nginx xong thì chạy từ máy: `VPS=root@<ip> bash deploy/ap-dung-nginx.sh`.
Script chép lên, chạy `nginx -t`, lỗi thì tự trả lại bản cũ.

## OneShield (CDN chống DDoS của iNET)

Tên miền trỏ về OneShield, OneShield mới chuyển tiếp về VPS. Vì vậy:

- nginx chỉ thấy 3 địa chỉ của OneShield. Khối `set_real_ip_from` trong
  `hangthaigiare.conf` lấy IP thật của khách từ header, để log và giới hạn
  đăng nhập tính theo từng khách. OneShield đổi địa chỉ thì phải sửa danh sách này.
- OneShield gọi `/health` vài giây một lần; nginx trả `ok` luôn, không qua WordPress.
- OneShield chèn thêm 2 script `/_rum/beacon.js` và `/_osh-cs/widget.js` vào
  mọi trang (kể cả wp-admin). Không có trong mã nguồn, đừng tìm trong theme.

Pool mặc định `www.conf` đã bị tắt bằng cách đổi tên thành `www.conf.tat`,
để chỉ còn pool `bbshop` chạy theo chế độ `ondemand` cho tiết kiệm RAM.

## File ở thư mục gốc của web

Thư mục `webroot/` chứa những file phải nằm ngay ở `/var/www/hangthaigiare/`,
cạnh `wp-config.php`. Khi dựng lại máy chủ thì chép hết vào đó.

| File | Để làm gì |
|---|---|
| `google421f134b6ba4ded0.html` | Xác minh quyền sở hữu với Google Search Console. **Không được xoá** — xoá là Google thu hồi quyền xác minh. |

## Lịch chạy tự động

```
0 3 * * * /usr/local/bin/sao-luu.sh
```

Sao lưu lúc 3 giờ sáng mỗi ngày, để ở `/root/backups`, mỗi loại giữ 7 bản gần nhất.
Ghi nhật ký vào `/var/log/sao-luu.log`.

## Hằng số tự thêm trong wp-config.php

Tệp `wp-config.php` **không** được đưa lên git vì chứa mật khẩu cơ sở dữ liệu và
khoá bảo mật. Khi dựng lại máy chủ, thêm các dòng sau vào:

```php
define( 'WP_REDIS_HOST', '127.0.0.1' );
define( 'WP_REDIS_PORT', 6379 );
define( 'WP_REDIS_DATABASE', 0 );

define( 'WP_MEMORY_LIMIT', '192M' );
define( 'WP_MAX_MEMORY_LIMIT', '256M' );
define( 'FS_METHOD', 'direct' );

define( 'DISALLOW_FILE_EDIT', true );
define( 'WP_DEBUG', false );
define( 'AUTOSAVE_INTERVAL', 120 );
define( 'WP_POST_REVISIONS', 5 );
define( 'EMPTY_TRASH_DAYS', 14 );
```

Tiền tố bảng: `wp_`

## Chứng chỉ SSL

Cấp bởi Let's Encrypt qua certbot, tự gia hạn. Kiểm tra bằng:

```
certbot certificates
systemctl status certbot.timer
```

## Khôi phục từ bản sao lưu

```bash
cd /root/backups
zcat bbshop-db-YYYYMMDD-HHMM.sql.gz | mysql bbshop
tar xzf bbshop-content-YYYYMMDD-HHMM.tar.gz -C /var/www/hangthaigiare
chown -R www-data:www-data /var/www/hangthaigiare/wp-content
```
