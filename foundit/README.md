# FoundIt — Campus Lost & Found (PHPLab03 – Requirement 1B)

Trang web để sinh viên đăng tin **nhặt được đồ** trong khuôn viên trường. Ai cũng xem được danh sách và
chi tiết tin; muốn đăng tin phải có tài khoản; người đăng quản lý tin của mình (sửa, xoá, đánh dấu
**đã trả lại**); Phòng Công tác Sinh viên (admin) quản lý mọi tin và đổi vai trò người dùng.

PHP thuần + PDO (MySQL/MariaDB), không framework, không ORM.

Hướng dẫn chạy chi tiết (MiniShop 1A + FoundIt) và cách làm Test Data Matrix T01–T16: xem `HUONG_DAN_CHAY_VA_KIEM_THU.md`.

## Chạy bằng XAMPP (khuyên dùng)

1. Copy thư mục `foundit/` vào `C:\xampp\htdocs\` (Windows) hoặc `/Applications/XAMPP/htdocs/` (macOS).
2. XAMPP Control Panel → **Start** Apache và MySQL.
3. http://localhost/phpmyadmin → tab **SQL** → dán toàn bộ `database/schema.sql` → **Go**
   (hoặc tab **Import** → chọn file `schema.sql`).
4. Thông tin kết nối DB **không** nằm trong code. XAMPP mặc định (root, không mật khẩu, cổng 3306) thì không cần làm gì.
   Nếu MySQL của bạn khác: copy `.env.example` thành `.env` rồi sửa `DB_USER`, `DB_PASS`, `DB_PORT`... File `.env` có trong `.gitignore`.
5. Mở http://localhost/foundit/db_test.php (phải thấy 12 tin, 3 người dùng) rồi http://localhost/foundit/

## Chạy bằng PHP built-in server

```bash
mysql -u root -p --default-character-set=utf8mb4 < database/schema.sql
cd foundit
php -S localhost:8000 router.php
```

Mở http://localhost:8000/. Built-in server không đọc `.htaccess`, nên phải chạy kèm `router.php`: file này chặn tải `.env` / file ẩn và chặn chạy PHP trong `uploads/`.

## Tài khoản mẫu

| Username | Vai trò | Ghi chú |
|---|---|---|
| admin | admin | Phòng Công tác Sinh viên |
| student | user | "User A" — chủ các tin #1, 3, 5, 7, 9, 11 |
| lan | user | "User B" — chủ các tin #2, 4, 6, 8, 10, 12 |

Mật khẩu của các tài khoản mẫu không ghi trong source code: xem file hướng dẫn chạy (nộp kèm riêng).

## Ảnh để thử upload (`sample-images/`)

| File | Dùng để |
|---|---|
| `photo-*.jpg` | Ảnh chụp thật, hợp lệ (< 2 MB) — đăng/sửa tin |
| `big-photo-over-2mb.jpg` | Ảnh thật ~2,4 MB → bị từ chối vì quá 2 MB |

`shell.jpg` (mã PHP đổi đuôi) không đi kèm vì phần mềm diệt virus hay chặn: tự tạo bằng Notepad theo file hướng dẫn.

Ảnh mẫu là ảnh chụp thật lấy từ Wikimedia Commons (giấy phép tự do).

## Cấu trúc

```
foundit/
├── config.php            đọc thông số DB từ biến môi trường / file .env (không chứa mật khẩu)
├── .env.example          mẫu file .env (copy thành .env; .env không đẩy lên GitHub)
├── .htaccess             chặn trình duyệt tải .env và các file ẩn
├── database/schema.sql   tạo DB foundit, bảng users/items (FK, ENUM, UNIQUE), dữ liệu mẫu
├── lib/
│   ├── bootstrap.php     session + config + $pdo + nạp thư viện
│   ├── db.php            kết nối PDO (ERRMODE_EXCEPTION, FETCH_ASSOC, utf8mb4)
│   ├── functions.php     e(), CSRF, flash, CATEGORIES, STATUSES, validate_item()
│   ├── auth.php          login/logout, require_login, require_role,
│   │                     can_manage_item(), require_item_manager() (hàm gác cửa 404/403)
│   └── upload.php        5 cửa upload ảnh, delete_upload()
├── partials/             header, footer, item_form (form dùng chung đăng/sửa)
├── index.php             danh sách: tìm title/location, lọc danh mục + trạng thái, 8 tin/trang
├── item.php              chi tiết tin (email chỉ hiện khi đã đăng nhập)
├── item_create.php       đăng tin (bắt buộc ảnh)
├── item_edit.php         sửa tin, thay ảnh (chủ tin hoặc admin)
├── item_status.php       đổi open ↔ returned (POST + CSRF)
├── item_delete.php       xoá tin + file ảnh (POST + CSRF)
├── my_items.php          tin của tôi + thống kê
├── register.php · login.php · logout.php · profile.php
├── admin_users.php       danh sách user + số tin đã đăng, nâng/hạ vai trò (admin)
├── db_test.php           kiểm tra kết nối (xoá khi deploy)
├── router.php            chỉ dùng khi chạy php -S: chặn .env, file ẩn, PHP trong uploads/
├── uploads/              .htaccess chặn chạy PHP; items/ (ảnh tin); avatars/
├── sample-images/        ảnh để thử upload
└── assets/style.css
```

## Bảng phân quyền

| Thao tác | Khách | User (không phải chủ) | Chủ tin | Admin |
|---|---|---|---|---|
| Xem danh sách / chi tiết | ✔ | ✔ | ✔ | ✔ |
| Xem email người đăng | ✘ | ✔ | ✔ | ✔ |
| Đăng tin | → login.php | ✔ | ✔ | ✔ |
| Sửa / xoá / đổi trạng thái | → login.php | **403** | ✔ | ✔ |
| Tin của tôi | → login.php | ✔ (của mình) | ✔ | ✔ |
| Quản lý người dùng | → login.php | **403** | **403** | ✔ (không tự đổi vai trò mình) |
