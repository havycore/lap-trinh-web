<?php
require_once __DIR__ . '/form-ui.php';

$old = $old ?? [];
$errors = $errors ?? [];
$flashError = $flashError ?? '';
$flashSuccess = $flashSuccess ?? '';
$topicVal = ui_old($old, 'topic', 'web');
$correctVal = ui_old($old, 'correct_option', 'A');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biên soạn câu hỏi - Trắc nghiệm</title>
  <link rel="stylesheet" href="../assets/css/form-ui.css">
</head>
<body>
  <header class="topbar">
    <div class="brand">TRẮC NGHIỆM THEO CHỦ ĐỀ</div>
    <nav class="nav-tabs">
      <a href="#" class="nav-tab">Đăng nhập</a>
      <a href="#" class="nav-tab">Danh sách bộ</a>
      <a href="#" class="nav-tab">Làm bài</a>
      <a href="#" class="nav-tab">Kết quả</a>
      <a href="question-form.php" class="nav-tab is-active">Biên soạn câu hỏi</a>
    </nav>
  </header>

  <main class="page-wrap">
    <div class="ui-card">
      <h2>Thêm / Sửa câu hỏi trắc nghiệm</h2>
      <p class="ui-subtitle">Mỗi câu gồm 4 phương án và chọn đúng 1 đáp án đúng.</p>

      <?php if ($flashError !== ''): ?>
        <div class="ui-alert ui-alert--error"><?= $flashError ?></div>
      <?php endif; ?>

      <?php if ($flashSuccess !== ''): ?>
        <div class="ui-alert ui-alert--success"><?= $flashSuccess ?></div>
      <?php endif; ?>

      <form method="POST" action="" novalidate>
        <div class="ui-field">
          <label for="topic">Chủ đề / Bộ câu hỏi</label>
          <select id="topic" name="topic" class="ui-select<?= ui_invalid_class($errors, 'topic') ?>">
            <option value="web" <?= $topicVal === 'web' ? 'selected' : '' ?>>Lập trình Web</option>
            <option value="db" <?= $topicVal === 'db' ? 'selected' : '' ?>>Cơ sở dữ liệu</option>
            <option value="network" <?= $topicVal === 'network' ? 'selected' : '' ?>>Mạng máy tính</option>
            <option value="dsa" <?= $topicVal === 'dsa' ? 'selected' : '' ?>>Cấu trúc dữ liệu</option>
          </select>
          <?php ui_render_error($errors, 'topic'); ?>
        </div>

        <div class="ui-field">
          <label for="question_content">Nội dung câu hỏi</label>
          <textarea
            id="question_content"
            name="question_content"
            class="ui-textarea<?= ui_invalid_class($errors, 'question_content') ?>"
            placeholder="Nhập nội dung câu hỏi..."
          ><?= ui_old($old, 'question_content') ?></textarea>
          <?php ui_render_error($errors, 'question_content'); ?>
        </div>

        <div class="ui-field">
          <label>4 phương án trả lời (tick chọn 1 đáp án đúng)</label>
          <?php foreach (['A', 'B', 'C', 'D'] as $opt): ?>
            <?php $key = 'option_' . strtolower($opt); ?>
            <div class="option-row">
              <input type="radio" name="correct_option" value="<?= $opt ?>" <?= $correctVal === $opt ? 'checked' : '' ?>>
              <input
                type="text"
                name="<?= $key ?>"
                class="ui-input<?= ui_invalid_class($errors, $key) ?>"
                placeholder="Phương án <?= $opt ?>"
                value="<?= ui_old($old, $key) ?>"
              >
            </div>
            <?php ui_render_error($errors, $key); ?>
          <?php endforeach; ?>
          <?php ui_render_error($errors, 'correct_option'); ?>
        </div>

        <div class="ui-actions">
          <button type="reset" class="ui-btn">Nhập lại</button>
          <button type="submit" class="ui-btn ui-btn--primary">Lưu câu hỏi</button>
        </div>
      </form>
    </div>
  </main>
</body>
</html>