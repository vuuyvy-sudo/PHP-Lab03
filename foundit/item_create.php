<?php
require __DIR__ . '/lib/bootstrap.php';
$me = require_login($pdo);                   

$data   = ['title' => '', 'description' => '', 'category' => '', 'location' => '', 'found_date' => date('Y-m-d')];
$errors = [];

if (is_post()) {
    verify_csrf();

    // 1) VALIDATE dữ liệu chữ
    $result = validate_item($_POST);
    $errors = $result['errors'];
    $data   = $result['data'];

    // 2) UPLOAD — chỉ nhận file khi dữ liệu đã đúng 
    $photo = null;
    if (!$errors) {
        $up = save_uploaded_image($_FILES['photo'] ?? null, 'items', $config['upload_max_bytes']);
        if (!$up['ok']) {
            $errors['photo'] = $up['error'];
        } elseif ($up['name'] === null) {
            $errors['photo'] = 'Vui lòng chọn ảnh món đồ (bắt buộc khi đăng tin).';
        } else {
            $photo = $up['name'];
        }
    }

    // 3) INSERT — user_id lấy từ SESSION ($me['id']), KHÔNG BAO GIỜ từ $_POST
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO items (user_id, title, description, category, location, found_date, status, photo)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $me['id'], $data['title'], $data['description'], $data['category'],
                $data['location'], $data['found_date'], 'open', $photo,
            ]);
            $newId = (int)$pdo->lastInsertId();
            flash('success', 'Đã đăng tin. Cảm ơn bạn đã giúp tìm lại đồ!');
            redirect_to('item.php?id=' . $newId);          
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            delete_upload('items', $photo);                 
            $errors['form'] = 'Không lưu được tin. Vui lòng thử lại.';
        }
    }
}

$pageTitle     = 'Đăng tin';
$submitLabel   = 'Đăng tin';
$photoRequired = true;
require __DIR__ . '/partials/header.php';
?>
<section class="page-head"><div><h1>Đăng tin nhặt được đồ</h1>
  <p class="muted">Tin của bạn sẽ hiển thị công khai để chủ nhân tìm lại.</p></div></section>
<?php if (isset($errors['form'])): ?><div class="alert alert-error"><?= e($errors['form']) ?></div><?php endif; ?>
<?php if ($errors && !isset($errors['form'])): ?><div class="alert alert-error">Vui lòng sửa các lỗi bên dưới.</div><?php endif; ?>
<?php require __DIR__ . '/partials/item_form.php'; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
