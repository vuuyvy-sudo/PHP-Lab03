# PHPLab03 – CRUD PDO and Auth

## Cấu trúc dự án

```text
PHPLab03/
│
├── minishop/    # Phần 1A: MiniShop – chạy và kiểm thử bài mẫu
│
└── foundit/     # Phần 1B: FoundIt – Campus Lost & Found
                 # PHP thuần + PDO
```

## 🛠️ Yêu cầu môi trường

- XAMPP (Apache, PHP 8.x).
- MariaDB/MySQL.
- phpMyAdmin.
- Visual Studio Code (khuyến nghị).

## Hướng dẫn chạy MiniShop (Phần 1A)

**Bước 1:** Sao chép thư mục `minishop` vào thư mục `htdocs` của XAMPP.

**Bước 2:** Mở phpMyAdmin và import file:

```text
minishop/database/schema.sql
```

**Bước 3:** Sao chép file cấu hình mẫu:

```text
config.example.php → config.php
```

Chỉnh sửa thông tin kết nối database trong `config.php` nếu cần.

**Bước 4:** Mở trình duyệt và truy cập:

[http://localhost/minishop/](http://localhost/minishop/)

## Hướng dẫn chạy FoundIt (Phần 1B)

**Bước 1:** Sao chép thư mục `foundit` vào thư mục `htdocs` của XAMPP.

**Bước 2:** Mở phpMyAdmin và import file:

```text
foundit/database/schema.sql
```

File SQL sẽ tạo database `foundit`, 3 tài khoản người dùng và 12 tin đăng mẫu.

**Bước 3:** Sao chép file môi trường mẫu:

```text
.env.example → .env
```

Điền thông tin kết nối database của máy bạn vào `.env`:

```env
DB_USER=root
DB_PASS=
```

**Lưu ý:** Với cấu hình XAMPP mặc định, tài khoản MySQL là `root` và mật khẩu để trống. Vì vậy, bạn có thể không cần tạo file `.env` nếu ứng dụng đã hỗ trợ cấu hình mặc định này.

**Bước 4:** Mở trình duyệt và truy cập:

[http://localhost/foundit/](http://localhost/foundit/)

## Ghi chú

- MiniShop và FoundIt là hai ứng dụng độc lập.
- Cần import database tương ứng trước khi chạy từng ứng dụng.
- Sử dụng `config.example.php` và `.env.example` làm file cấu hình mẫu.
