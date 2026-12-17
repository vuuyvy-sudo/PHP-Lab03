<?php
require __DIR__ . '/lib/bootstrap.php';
$me = current_user($pdo);

$item = find_item($pdo, int_id($_GET['id'] ?? null));
if ($item === null) {
    abort_page($pdo, 404, 'Not Found', 'Tin đăng không tồn tại hoặc đã bị xoá.');
}
$canManage = can_manage_item($me, $item);

$pageTitle = $item['title'];
require __DIR__ . '/partials/header.php';
?>
<p><a href="index.php">← Danh sách tin</a></p>
<div class="detail">
  <div class="detail-photo">
    <img src="<?= e(upload_url('items', $item['photo'])) ?>" alt="<?= e($item['title']) ?>">
  </div>
  <section class="panel detail-info">
    <p class="cat"><?= e(category_label($item['category'])) ?></p>
    <h1><?= e($item['title']) ?></h1>
    <p><span class="badge badge-<?= e($item['status']) ?>"><?= e(status_label($item['status'])) ?></span></p>

    <dl class="facts">
      <dt>Nơi nhặt được</dt><dd><?= e($item['location']) ?></dd>
      <dt>Ngày nhặt được</dt><dd><?= e(format_date($item['found_date'])) ?></dd>
      <dt>Người đăng</dt><dd><?= e($item['full_name']) ?> (@<?= e($item['username']) ?>)</dd>
      <dt>Liên hệ</dt>
      <dd>
        <?php if ($me): ?>
          <a href="mailto:<?= e($item['email']) ?>"><?= e($item['email']) ?></a>
        <?php else: ?>
          <span class="muted"><a href="login.php">Đăng nhập</a> để xem email liên hệ</span>
        <?php endif; ?>
      </dd>
    </dl>

    <div class="desc"><?= nl2br(e($item['description'])) ?></div>

    <?php if ($canManage): ?>
      <div class="actions">
        <a class="btn ghost sm" href="item_edit.php?id=<?= (int)$item['id'] ?>">Sửa</a>
        <form method="post" action="item_status.php" class="inline">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
          <button class="btn sm"><?= $item['status'] === 'open' ? '✓ Đánh dấu đã trả' : '↺ Mở lại tin' ?></button>
        </form>
        <form method="post" action="item_delete.php" class="inline" onsubmit="return confirm('Xoá tin này? Ảnh cũng sẽ bị xoá.');">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
          <button class="btn sm danger">Xoá</button>
        </form>
      </div>
      <?php if (is_admin($me) && (int)$item['user_id'] !== (int)$me['id']): ?>
        <p class="muted small">Bạn đang quản lý tin của người khác với vai trò admin.</p>
      <?php endif; ?>
    <?php endif; ?>
  </section>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
