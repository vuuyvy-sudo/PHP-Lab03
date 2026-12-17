<?php
require __DIR__ . '/lib/bootstrap.php';
$me = require_login($pdo);

// Chỉ các tin của chính mình: WHERE user_id = id trong session
$stmt = $pdo->prepare(
    'SELECT id, title, category, location, found_date, status, photo, created_at
     FROM items WHERE user_id = ?
     ORDER BY found_date DESC, id DESC'
);
$stmt->execute([$me['id']]);
$items = $stmt->fetchAll();

// Thống kê
$stmt = $pdo->prepare(
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(status = 'open'), 0)     AS open_count,
            COALESCE(SUM(status = 'returned'), 0) AS returned_count
     FROM items WHERE user_id = ?"
);
$stmt->execute([$me['id']]);
$stats = $stmt->fetch();

$pageTitle = 'Tin của tôi';
require __DIR__ . '/partials/header.php';
?>
<section class="page-head">
  <div><h1>Tin của tôi</h1><p class="muted">Các tin do <?= e($me['full_name']) ?> (@<?= e($me['username']) ?>) đăng</p></div>
  <a class="btn" href="item_create.php">+ Đăng tin</a>
</section>

<section class="stats">
  <div class="panel stat"><span class="num"><?= (int)$stats['total'] ?></span><span class="muted">Tổng số tin</span></div>
  <div class="panel stat"><span class="num warn"><?= (int)$stats['open_count'] ?></span><span class="muted">Đang chờ chủ</span></div>
  <div class="panel stat"><span class="num ok"><?= (int)$stats['returned_count'] ?></span><span class="muted">Đã trả lại</span></div>
</section>

<?php if (!$items): ?>
  <div class="panel empty">Bạn chưa đăng tin nào. <a href="item_create.php">Đăng tin đầu tiên</a></div>
<?php else: ?>
<div class="panel table-wrap">
<table class="table">
  <thead><tr><th>Ảnh</th><th>Tin</th><th>Ngày nhặt</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
  <tbody>
  <?php foreach ($items as $it): ?>
    <tr>
      <td><img class="mini" src="<?= e(upload_url('items', $it['photo'])) ?>" alt=""></td>
      <td><a href="item.php?id=<?= (int)$it['id'] ?>"><strong><?= e($it['title']) ?></strong></a><br>
          <span class="muted small"><?= e(category_label($it['category'])) ?> · 📍 <?= e($it['location']) ?></span></td>
      <td class="small"><?= e(format_date($it['found_date'])) ?></td>
      <td><span class="badge badge-<?= e($it['status']) ?>"><?= e(status_label($it['status'])) ?></span></td>
      <td class="nowrap">
        <a class="btn ghost sm" href="item_edit.php?id=<?= (int)$it['id'] ?>">Sửa</a>
        <form method="post" action="item_status.php" class="inline">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
          <input type="hidden" name="back" value="my">
          <button class="btn sm"><?= $it['status'] === 'open' ? '✓ Đã trả' : '↺ Mở lại' ?></button>
        </form>
        <form method="post" action="item_delete.php" class="inline" onsubmit="return confirm('Xoá tin này?');">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
          <input type="hidden" name="back" value="my">
          <button class="btn sm danger">Xoá</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
