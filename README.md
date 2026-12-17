\# PHPLab03 – CRUD PDO and Auth



\## Cấu trúc

\- `minishop/` – Phần 1A: chạy và kiểm thử MiniShop mẫu

\- `foundit/` – Phần 1B: FoundIt – Campus Lost \& Found (PHP thuần + PDO)



\## Yêu cầu

XAMPP (Apache, PHP 8.x, MariaDB/MySQL), phpMyAdmin.



\## Cách chạy MiniShop (1A)

1\. Chép thư mục `minishop` vào `htdocs`.

2\. Import `minishop/database/schema.sql` trong phpMyAdmin.

3\. Copy `config.example.php` thành `config.php`, sửa thông tin DB nếu cần.

4\. Mở http://localhost/minishop/



\## Cách chạy FoundIt (1B)

1\. Chép thư mục `foundit` vào `htdocs`.

2\. Import `foundit/database/schema.sql` (tạo database `foundit`, 3 user, 12 tin mẫu).

3\. Copy `.env.example` thành `.env`, điền DB\_USER / DB\_PASS của máy bạn.

&#x20;  Mặc định XAMPP: root, mật khẩu rỗng – không cần `.env` vẫn chạy được.

4\. Mở http://localhost/foundit/



