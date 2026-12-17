<?php
declare(strict_types=1);

/** Danh mục cố định: khoá lưu trong DB => nhãn hiển thị. */
const CATEGORIES = [
    'electronics' => 'Đồ điện tử',
    'documents'   => 'Giấy tờ / thẻ',
    'wallet'      => 'Ví / tiền',
    'clothing'    => 'Quần áo / balo',
    'other'       => 'Khác',
];

/** Trạng thái tin: khoá trong DB => nhãn hiển thị. */
const STATUSES = [
    'open'     => 'Đang chờ chủ',
    'returned' => 'Đã trả lại',
];

/** Escape mọi thứ trước khi in ra HTML (chống XSS) — rule S01. */
function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect_to(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** Endpoint chỉ nhận POST: GET (hay method khác) -> 405 — rule O02. */
function require_post(): void
{
    if (!is_post()) {
        http_response_code(405);
        header('Allow: POST');
        exit('405 — Method Not Allowed. Thao tác này chỉ nhận POST.');
    }
}

/** Đọc id nguyên dương; trả về null nếu không hợp lệ ("abc", "-1", "1.5", rỗng...). */
function int_id(mixed $raw): ?int
{
    $id = filter_var($raw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Gọi ở đầu mọi nhánh POST. Thiếu / sai token -> 403 và dừng. */
function verify_csrf(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(403);
        exit('403 — CSRF token không hợp lệ. Hãy tải lại trang và thử lại.');
    }
}

/* ---------- Flash message (hiện 1 lần sau redirect) ---------- */

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

/* ---------- Hiển thị ---------- */

function category_label(string $key): string
{
    return CATEGORIES[$key] ?? 'Khác';
}

function status_label(string $key): string
{
    return STATUSES[$key] ?? $key;
}

/** '2026-12-14' -> '14/12/2026' */
function format_date(?string $ymd): string
{
    if (!$ymd) {
        return '';
    }
    $d = DateTime::createFromFormat('!Y-m-d', substr($ymd, 0, 10));
    return $d ? $d->format('d/m/Y') : '';
}

/* ---------- Validation tin đăng (dùng chung cho create & edit) ---------- */

function validate_item(array $input): array
{
    $errors = [];
    $title       = trim((string)($input['title'] ?? ''));
    $description = trim((string)($input['description'] ?? ''));
    $location    = trim((string)($input['location'] ?? ''));
    $category    = (string)($input['category'] ?? '');
    $foundDate   = trim((string)($input['found_date'] ?? ''));

    $len = mb_strlen($title);
    if ($len < 3 || $len > 120) {
        $errors['title'] = 'Tiêu đề phải từ 3 đến 120 ký tự.';
    }
    $len = mb_strlen($description);
    if ($len < 10 || $len > 1000) {
        $errors['description'] = 'Mô tả phải từ 10 đến 1000 ký tự.';
    }
    $len = mb_strlen($location);
    if ($len < 2 || $len > 100) {
        $errors['location'] = 'Nơi nhặt được phải từ 2 đến 100 ký tự.';
    }
    if (!array_key_exists($category, CATEGORIES)) {
        $errors['category'] = 'Vui lòng chọn một danh mục hợp lệ.';
    }

    $date = DateTime::createFromFormat('!Y-m-d', $foundDate);
    if (!$date || $date->format('Y-m-d') !== $foundDate) {
        $errors['found_date'] = 'Ngày nhặt được phải đúng định dạng năm-tháng-ngày.';
    } elseif ($date > new DateTime('today')) {
        $errors['found_date'] = 'Ngày nhặt được không được ở tương lai.';
    }

    return [
        'errors' => $errors,
        'data'   => [
            'title'       => $title,
            'description' => $description,
            'location'    => $location,
            'category'    => $category,
            'found_date'  => $foundDate,
        ],
    ];
}
