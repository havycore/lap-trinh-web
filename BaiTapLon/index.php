<?php
require_once __DIR__ . '/app.php';

function render_top(string $active): void {
    $u = current_user();
    $tabs = [
        'auth'   => ['AuthForm.php', 'Đăng nhập'],
        'topics' => ['TopicForm.php', 'Chọn chủ đề'],
        'quiz'   => ['QuizForm.php', 'Làm bài'],
        'result' => ['ResultForm.php', 'Kết quả'],
        'crud'   => ['CrudForm.php', 'Quản lý CRUD'],
    ];
    ?>
    <!DOCTYPE html>
    <html lang="vi">
    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <title>QUIZZ TRẮC NGHIỆM THEO CHỦ ĐỀ</title>
      <link rel="stylesheet" href="style.css" />
      <style>
        .nav a {
          background: transparent; color: #d5e0ee; text-decoration: none;
          border: 1px solid rgba(255,255,255,0.22);
          padding: 7px 12px; border-radius: 7px; font-size: 13px; display: inline-block;
        }
        .nav a.active, .nav a:hover {
          background: var(--white); color: var(--navy); border-color: var(--white); font-weight: 600;
        }
        .seg a {
          text-decoration: none; text-align: center; padding: 11px;
          font-weight: 600; color: var(--muted); border-bottom: 2px solid transparent;
        }
        .seg a.active { color: var(--navy); border-bottom-color: var(--navy); }
        .err { color: var(--bad); font-size: 12.5px; margin-top: 4px; display: block; }
        .flash { padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 13.5px; }
        .flash-ok { background: var(--ok-bg); color: var(--ok); border: 1px solid #b7dfc7; }
        .flash-bad { background: var(--bad-bg); color: var(--bad); border: 1px solid #f3c8ce; }
        .chip-box { display: flex; align-items: center; gap: 8px; }
        .logout-btn { color: #fff; font-size: 12.5px; text-decoration: underline; }
      </style>
    </head>
    <body>
      <header class="topbar">
        <div class="brand"><span class="logo">Q</span> QUIZZ TRẮC NGHIỆM THEO CHỦ ĐỀ</div>
        <nav class="nav" id="nav">
          <?php foreach ($tabs as $key => [$href, $label]): ?>
            <a href="<?= e($href) ?>" class="<?= $active === $key ? 'active' : '' ?>"><?= e($label) ?></a>
          <?php endforeach; ?>
        </nav>
        <div class="chip-box">
          <div class="chip" id="userChip">
            <?= $u ? 'Xin chào, ' . e($u['full_name']) : 'Chưa đăng nhập' ?>
          </div>
          <?php if ($u): ?>
            <a class="logout-btn" href="AuthForm.php?action=logout">Thoát</a>
          <?php endif; ?>
        </div>
      </header>
      <main class="wrap">
    <?php
}

function render_end(): void {
    echo "</main></body></html>";
}

if (basename($_SERVER['PHP_SELF']) === 'index.php') {
    header('Location: AuthForm.php');
    exit;
}
