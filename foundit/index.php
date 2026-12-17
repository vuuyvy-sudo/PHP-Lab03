<?php
require __DIR__ . '/lib/bootstrap.php';
$me = current_user($pdo);

// 1) Đọc tham số GET
$q        = trim((string)($_GET['q'] ?? ''));
$category = (string)($_GET['category'] ?? '');
$status   = (string)($_GET['status'] ?? 'open');
$page     = max(1, (int)($_GET['page'] ?? 1));

// 2) Whitelist (rule L02): giá trị lạ bị bỏ qua -> về mặc định, không bao giờ vào SQL
if (!array_key_exists($category, CATEGORIES)) {
    $category = '';                      // '' = tất cả danh mục
}
$statusOptions = ['open' => 'Đang chờ chủ', 'returned' => 'Đã trả lại', 'all' => 'Mọi trạng thái'];
if (!array_key_exists($status, $statusOptions)) {
    $status = 'open';                    // mặc định chỉ hiện tin open (rule L01)
}

// 3) Ghép WHERE từ các bộ lọc — mọi giá trị đi qua placeholder
$conds  = [];
$params = [];
if ($q !== '') {
    // Tìm LIKE trên title HOẶC location. Hai placeholder riêng vì EMULATE_PREPARES=false
    $conds[] = '(i.title LIKE :q1 OR i.location LIKE :q2)';
    $params[':q1'] = '%' . $q . '%';
    $params[':q2'] = '%' . $q . '%';
}
if ($category !== '') {
    $conds[] = 'i.category = :category';
    $params[':category'] = $category;
}
if ($status !== 'all') {
    $conds[] = 'i.status = :status';
    $params[':status'] = $status;
}
$where = $conds ? 'WHERE ' . implode(' AND ', $conds) : '';

// 4) Đếm tổng số tin để tính số trang
$stmt = $pdo->prepare("SELECT COUNT(*) FROM items i $where");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();

$perPage = (int)$config['per_page'];         
$pages   = max(1, (int)ceil($total / $perPage));
$page    = min($page, $pages);
$offset  = ($page - 1) * $perPage;

// 5) Lấy đúng một trang: LIMIT/OFFSET là số nguyên -> PDO::PARAM_INT
$sql = "SELECT i.id, i.title, i.category, i.location, i.found_date, i.status, i.photo, u.username
        FROM items i JOIN users u ON u.id = i.user_id
        $where
        ORDER BY i.found_date DESC, i.id DESC
        LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$items = $stmt->fetchAll();

$pageTitle = 'Tin đăng';
require __DIR__ . '/partials/header.php';
?>
<section class="page-head">
  <div>
    <h1>Đồ thất lạc trong campus</h1>
    <p class="muted"><?= $total ?> tin đăng<?= $q !== '' ? ' khớp với “' . e($q) . '”' : '' ?></p>
  </div>
  <?php if ($me): ?><a class="btn" href="item_create.php">+ Đăng tin nhặt được đồ</a><?php endif; ?>
</section>

<form class="panel toolbar" method="get" action="index.php">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm theo tên món đồ hoặc nơi nhặt...">
  <select name="category">
    <option value="">Tất cả danh mục</option>
    <?php foreach (CATEGORIES as $key => $label): ?>
      <option value="<?= e($key) ?>" <?= $category === $key ? 'selected' : '' ?>><?= e($label) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="status">
    <?php foreach ($statusOptions as $key => $label): ?>
      <option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn">Lọc</button>
  <?php if ($q !== '' || $category !== '' || $status !== 'open'): ?>
    <a class="btn ghost" href="index.php">Xoá lọc</a>
  <?php endif; ?>
</form>

<?php if (!$items): ?>
  <div class="panel empty">Không có tin nào phù hợp.</div>
<?php else: ?>
  <section class="grid">
    <?php foreach ($items as $it): ?>
      <a class="card" href="item.php?id=<?= (int)$it['id'] ?>">
        <div class="thumb">
          <img src="<?= e(upload_url('items', $it['photo'])) ?>" alt="<?= e($it['title']) ?>" loading="lazy">
          <?php if ($it['status'] === 'returned'): ?><span class="ribbon">Đã trả lại</span><?php endif; ?>
        </div>
        <div class="card-body">
          <p class="cat"><?= e(category_label($it['category'])) ?></p>
          <h3><?= e($it['title']) ?></h3>
          <p class="muted small">📍 <?= e($it['location']) ?> · <?= e(format_date($it['found_date'])) ?></p>
          <p class="small">
            <span class="badge badge-<?= e($it['status']) ?>"><?= e(status_label($it['status'])) ?></span>
            <span class="muted">· đăng bởi <?= e($it['username']) ?></span>
          </p>
        </div>
      </a>
    <?php endforeach; ?>
  </section>

  <?php if ($pages > 1): ?>
    <nav class="pager">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <?php $url = 'index.php?' . http_build_query(['q' => $q, 'category' => $category, 'status' => $status, 'page' => $i]); ?>
        <a class="<?= $i === $page ? 'current' : '' ?>" href="<?= e($url) ?>"><?= $i ?></a>
      <?php endfor; ?>
    </nav>
  <?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
