<?php
// Form dùng chung cho Đăng tin và Sửa tin.
// Cần có: $data (title, description, category, location, found_date), $errors, $submitLabel, $photoRequired;
// tuỳ chọn: $currentPhoto, $cancelUrl.
// LƯU Ý: form KHÔNG có field user_id — chủ tin luôn lấy từ session (rule C02).
?>
<form class="panel form" method="post" enctype="multipart/form-data" novalidate>
  <?= csrf_field() ?>

  <label>Tiêu đề (món đồ nhặt được)
    <input name="title" value="<?= e($data['title']) ?>" maxlength="120" placeholder="VD: Đồng hồ Citizen dây da nâu">
  </label>
  <?php if (isset($errors['title'])): ?><p class="err"><?= e($errors['title']) ?></p><?php endif; ?>

  <div class="row2">
    <div>
      <label>Danh mục
        <select name="category">
          <option value="">— Chọn danh mục —</option>
          <?php foreach (CATEGORIES as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $data['category'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <?php if (isset($errors['category'])): ?><p class="err"><?= e($errors['category']) ?></p><?php endif; ?>
    </div>
    <div>
      <label>Ngày nhặt được
        <input type="date" name="found_date" value="<?= e($data['found_date']) ?>">
      </label>
      <?php if (isset($errors['found_date'])): ?><p class="err"><?= e($errors['found_date']) ?></p><?php endif; ?>
    </div>
  </div>

  <label>Nơi nhặt được
    <input name="location" value="<?= e($data['location']) ?>" maxlength="100" placeholder="VD: Thư viện tầng 4, Phòng máy D2.07...">
  </label>
  <?php if (isset($errors['location'])): ?><p class="err"><?= e($errors['location']) ?></p><?php endif; ?>

  <label>Mô tả chi tiết
    <textarea name="description" rows="5" maxlength="1000" placeholder="Màu sắc, đặc điểm nhận dạng, đang gửi ở đâu..."><?= e($data['description']) ?></textarea>
  </label>
  <?php if (isset($errors['description'])): ?><p class="err"><?= e($errors['description']) ?></p><?php endif; ?>

  <label>Ảnh món đồ (JPG/PNG/WEBP, tối đa 2 MB)<?= $photoRequired ? ' — <b>bắt buộc</b>' : ' — để trống nếu giữ ảnh cũ' ?>
    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
  </label>
  <?php if (isset($errors['photo'])): ?><p class="err"><?= e($errors['photo']) ?></p><?php endif; ?>

  <?php if (!empty($currentPhoto)): ?>
    <div class="current-image">
      <img src="<?= e(upload_url('items', $currentPhoto)) ?>" alt="Ảnh hiện tại">
      <span class="muted small">Ảnh hiện tại. Chọn ảnh mới để thay (ảnh cũ sẽ bị xoá khỏi server).</span>
    </div>
  <?php endif; ?>

  <div class="actions">
    <button class="btn"><?= e($submitLabel) ?></button>
    <a class="btn ghost" href="<?= e($cancelUrl ?? 'index.php') ?>">Huỷ</a>
  </div>
</form>
