# fakehay.live

Mã nguồn PHP web app `fakehay.live` — giao diện/quản trị với PHP + MySQL, Composer dependencies, tài nguyên tĩnh (CSS/JS/fonts/images) và file SQL mẫu.

## Cấu trúc chính

| Thư mục / file | Mô tả |
| --- | --- |
| `admin/`, `dash.php` | Trang quản trị & dashboard |
| `client/`, `include/` | Giao diện khách hàng & layout dùng chung |
| `config/`, `function/`, `server/` | Cấu hình, xử lý nghiệp vụ & model |
| `app/`, `public/` | AJAX endpoints & tài nguyên tĩnh |
| `fakebank1.sql` | Cấu trúc & dữ liệu mẫu MySQL |
| `composer.json` | PHP dependencies (PHPMailer, Cloudflare, Google API, React) |

## Cài đặt local (PHP + MySQL)

1. Copy `config.ini` / `function/connect/config.ini.php` và điều chỉnh thông số MySQL cho máy của bạn.
2. Import `fakebank1.sql` vào database.
3. Chạy `composer install` để cài dependencies PHP.
4. Trỏ document root của web server tới thư mục này.

> **Lưu ý bảo mật:** Đây là bản sao mã nguồn để lưu trữ / giới thiệu. Không dùng trực tiếp làm production nếu chưa thay đổi các khóa, token, mật khẩu mẫu và cấu hình máy chủ.

---

Trần Thanh Sang · ThanhSangDev
