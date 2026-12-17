<?php
require __DIR__ . '/lib/bootstrap.php';
// Gác cửa ở DÒNG ĐẦU: login -> 404 -> 403 (chủ tin hoặc admin)
[$me, $item] = require_item_manager($pdo, $_GET['id'] ?? null);

$data = [
    'title'       => $item['title'],
    'description' => $item['description'],
    'category'    => $item['category'],
    'location'    => $item['location'],
    'found_date'  => $item['found_date'],
];
$errors = [];

if (is_post()) {
    verify_csrf();
    $result = validate_item($_POST);
    $errors = $result['errors'];
    $data   = $result['data'];

    // Ảnh KHÔNG bắt buộc khi sửa: không chọn file -> giữ ảnh cũ
    $photo = $item['photo'];
    if (!$errors) {
        $up = save_uploaded_image($_FILES['photo'] ?? null, 'items', $config['upload_max_bytes']);
        if (!$up['ok']) {
            $errors['photo'] = $up['error'];
        } elseif ($up['name'] !== null) {
            $photo = $up['name'];
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE items SET title = ?, description = ?, category = ?, location = ?, found_date = ?, photo = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $data['title'], $data['description'], $data['category'],
            $data['location'], $data['found_date'], $photo, $item['id'],
        ]);
        if ($photo !== $item['photo']) {
            delete_upload('items', $item['photo']);   
        }
        flash('success', 'Đã cập nhật tin #' . (int)$item['id'] . '.');
        redirect_to('item.php?id=' . (int)$item['id']);
    }
}

$pageTitle     = 'Sửa tin';
$submitLabel   = 'Lưu thay đổi';
$photoRequired = false;
$currentPhoto  = $item['photo'];
$cancelUrl     = 'item.php?id=' . (int)$item['id'];
require __DIR__ . '/partials/header.php';
?>
<section class="page-head"><h1>Sửa tin #<?= (int)$item['id'] ?></h1></section>
<?php require __DIR__ . '/partials/item_form.php'; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
