<?php
require __DIR__ . '/lib/bootstrap.php';

require_post();                             
verify_csrf();                               
[$me, $item] = require_item_manager($pdo, $_POST['id'] ?? null); 

// Đảo trạng thái open <-> returned
$newStatus = $item['status'] === 'open' ? 'returned' : 'open';
$stmt = $pdo->prepare('UPDATE items SET status = ? WHERE id = ?');
$stmt->execute([$newStatus, $item['id']]);

flash('success', $newStatus === 'returned'
    ? 'Đã đánh dấu tin #' . (int)$item['id'] . ' là "Đã trả lại". Cảm ơn bạn!'
    : 'Đã mở lại tin #' . (int)$item['id'] . '.');

// Quay lại trang đã bấm 
$back = ($_POST['back'] ?? '') === 'my' ? 'my_items.php' : 'item.php?id=' . (int)$item['id'];
redirect_to($back);
