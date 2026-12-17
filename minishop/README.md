# MiniShop — PHPLab03 (Instruction)

Ứng dụng mẫu cho bài Lab03: **PDO + CRUD + Prepared Statements** (Bài 8) và
**Authentication, Authorization & File Upload** (Bài 9).

## Chạy bằng XAMPP (khuyên dùng)

1. Copy cả thư mục `minishop/` vào `C:\xampp\htdocs\` (Windows) hoặc `/Applications/XAMPP/htdocs/` (macOS).
2. Mở XAMPP Control Panel, bấm **Start** cho Apache và MySQL.
3. Mở http://localhost/phpmyadmin → tab **SQL** → dán toàn bộ nội dung `database/schema.sql` → **Go**.
4. Nếu MySQL của bạn có mật khẩu hoặc cổng khác 3306, sửa `config.php`.
5. Mở http://localhost/minishop/db_test.php để kiểm tra kết nối, rồi http://localhost/minishop/

## Chạy bằng PHP built-in server

```bash
cd minishop
php -S localhost:8000
```

Mở http://localhost:8000/ (MySQL vẫn phải đang chạy và đã import `schema.sql`).
Lưu ý: built-in server không đọc `.htaccess`, nên lớp chặn PHP trong `uploads/` chỉ có tác dụng trên Apache.

## Tài khoản mẫu

| Username | Mật khẩu | Vai trò |
|---|---|---|
| admin | Admin@123 | admin |
| student | Student@123 | user |

## Ảnh để thử upload

Thư mục `sample-images/`: ảnh sản phẩm (`*.jpg`), avatar (`avatar-*.png`) và `fake-image.jpg`
(thực chất là file văn bản đổi đuôi .jpg, phải bị từ chối vì finfo nhận ra kiểu thật là `text/plain`).

## Cấu trúc

```
minishop/
├── config.php            thông số DB (không đẩy lên GitHub)
├── config.example.php    bản mẫu để đẩy lên GitHub thay cho config.php
├── database/schema.sql   tạo DB, bảng users/products, dữ liệu mẫu
├── lib/                  bootstrap, db (PDO), functions, auth, upload
├── partials/             header, footer, form sản phẩm
├── index.php             danh sách + tìm kiếm + sắp xếp + phân trang
├── product_create.php    thêm (admin)
├── product_edit.php      sửa (admin)
├── product_delete.php    xoá, chỉ POST (admin)
├── register.php · login.php · logout.php
├── profile.php           hồ sơ + avatar (user tự sửa của mình)
├── admin_users.php       đổi vai trò user (admin)
├── db_test.php           kiểm tra kết nối (xoá khi deploy)
├── uploads/              ảnh đã upload (+ .htaccess chặn chạy PHP)
└── assets/style.css
```
