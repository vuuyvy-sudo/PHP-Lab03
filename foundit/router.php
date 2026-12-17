<?php
// Chỉ dùng cho PHP built-in server: php -S localhost:8000 router.php
// (built-in server không đọc .htaccess nên phải tự chặn ở đây)
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

// 1) Không cho tải file/thư mục ẩn: .env, .env.example, .gitignore, .git/...
// 2) Không cho chạy file PHP nằm trong uploads/
if (preg_match('#/\.#', $path) || preg_match('#^/uploads/.*\.(php|phtml|phar|phps)$#i', $path)) {
    http_response_code(404);
    exit('404 Not Found');
}
return false;   // còn lại: để built-in server xử lý như bình thường
