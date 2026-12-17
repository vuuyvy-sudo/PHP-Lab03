<?php
require __DIR__ . '/lib/bootstrap.php';

require_post();                              // không xoá bằng link GET -> 405 (rule O02)
verify_csrf();                               // thiếu / sai token -> 403
[$me, $item] = require_item_manager($pdo, $_POST['id'] ?? null);   // không phải chủ / admin -> 403

// Xoá dòng trong DB trước, thành công rồi mới xoá file (tránh mất ảnh khi DB lỗi)
$stmt = $pdo->prepare('DELETE FROM items WHERE id = ?');
$stmt->execute([$item['id']]);

if ($stmt->rowCount() === 1) {
    delete_upload('items', $item['photo']);  // rule O03: xoá file ảnh trong uploads/items/
    flash('success', 'Đã xoá tin #' . (int)$item['id'] . ': ' . $item['title'] . '.');
} else {
    flash('error', 'Không xoá được tin #' . (int)$item['id'] . '.');
}

$back = ($_POST['back'] ?? '') === 'my' ? 'my_items.php' : 'index.php';
redirect_to($back);
