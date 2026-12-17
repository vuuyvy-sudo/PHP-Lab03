<?php
declare(strict_types=1);
// Authentication (bạn là ai?) và Authorization (bạn được làm gì?).
// Hai lớp phân quyền: theo VAI TRÒ (require_role) và theo QUYỀN SỞ HỮU (can_manage_item).

/** Ghi người dùng vào session sau khi password_verify thành công — rule A03. */
function login_user(array $user): void
{
    session_regenerate_id(true);              
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['role']    = $user['role'];
}

/** Xoá ở cả hai đầu: dữ liệu server và cookie ở trình duyệt. */
function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function current_user(PDO $pdo): ?array
{
    static $cache = false;
    if ($cache !== false) {
        return $cache;
    }
    if (empty($_SESSION['user_id'])) {
        return $cache = null;
    }
    $stmt = $pdo->prepare('SELECT id, username, email, full_name, role, avatar FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    if (!$user) {
        logout_user();
        return $cache = null;
    }
    $_SESSION['role'] = $user['role'];
    return $cache = $user;
}

function is_admin(?array $user): bool
{
    return $user !== null && $user['role'] === 'admin';
}

/** In trang lỗi (403/404) có header/footer rồi dừng. */
function abort_page(PDO $pdo, int $code, string $title, string $message): never
{
    http_response_code($code);
    $pageTitle = $code . ' ' . $title;
    require __DIR__ . '/../partials/header.php';
    echo '<section class="panel center error-page"><h1>' . $code . ' — ' . e($title) . '</h1>'
       . '<p>' . e($message) . '</p>'
       . '<p><a class="btn" href="index.php">Về danh sách tin</a></p></section>';
    require __DIR__ . '/../partials/footer.php';
    exit;
}

/** Canh cửa 1: chưa đăng nhập -> chuyển về login.php (303). */
function require_login(PDO $pdo): array
{
    $user = current_user($pdo);
    if ($user === null) {
        flash('error', 'Vui lòng đăng nhập để tiếp tục.');
        redirect_to('login.php');
    }
    return $user;
}

/** Canh cửa 2 (RBAC): đã đăng nhập nhưng sai vai trò -> 403. */
function require_role(PDO $pdo, string $role): array
{
    $user = require_login($pdo);
    if ($user['role'] !== $role) {
        abort_page($pdo, 403, 'Forbidden', 'Bạn đã đăng nhập nhưng không có quyền truy cập trang này.');
    }
    return $user;
}

/** Quyền sở hữu */
function can_manage_item(?array $user, array $item): bool
{
    if ($user === null) {
        return false;
    }
    return is_admin($user) || (int)$item['user_id'] === (int)$user['id'];
}

/** Tìm 1 tin theo id; không có -> null. */
function find_item(PDO $pdo, ?int $id): ?array
{
    if ($id === null) {
        return null;
    }
    $stmt = $pdo->prepare(
        'SELECT i.*, u.username, u.full_name, u.email
         FROM items i JOIN users u ON u.id = i.user_id
         WHERE i.id = ?'
    );
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    return $item ?: null;
}

/**
 * HÀM GÁC CỬA cho mọi thao tác quản lý tin (edit / status / delete):
 *   chưa đăng nhập -> login.php   |  id sai / không có -> 404   |  không phải chủ & không phải admin -> 403
 * Trả về [user, item] đã được kiểm tra. Trang gọi hàm này phải dùng $item['id'] (không dùng lại input).
 */
function require_item_manager(PDO $pdo, mixed $rawId): array
{
    $user = require_login($pdo);
    $item = find_item($pdo, int_id($rawId));
    if ($item === null) {
        abort_page($pdo, 404, 'Not Found', 'Tin đăng không tồn tại hoặc đã bị xoá.');
    }
    if (!can_manage_item($user, $item)) {
        abort_page($pdo, 403, 'Forbidden', 'Bạn không phải người đăng tin này nên không được sửa, xoá hay đổi trạng thái.');
    }
    return [$user, $item];
}
