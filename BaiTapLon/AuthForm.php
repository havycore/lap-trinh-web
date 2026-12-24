<?php
require_once __DIR__ . '/index.php';

if (($_GET['action'] ?? '') === 'logout') {
    unset($_SESSION['user']);
    header('Location: AuthForm.php?mode=login');
    exit;
}

$mode = ($_GET['mode'] ?? $_POST['mode'] ?? 'login') === 'register' ? 'register' : 'login';
$errors = [];
$old = ['name' => '', 'email' => ''];
$flash = pull_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = ($_POST['mode'] ?? 'login') === 'register' ? 'register' : 'login';
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = (string)($_POST['pass'] ?? '');
    $old = ['name' => $name, 'email' => $email];

    if ($mode === 'register' && mb_strlen($name, 'UTF-8') < 2) {
        $errors['name'] = 'Họ và tên phải có ít nhất 2 ký tự.';
    }
    if (!is_valid_hnmu_email($email)) {
        $errors['email'] = 'Email phải đúng định dạng và có đuôi @hnmu.edu.vn.';
    }
    if (strlen($pass) < 6) {
        $errors['pass'] = 'Mật khẩu phải có ít nhất 6 ký tự.';
    }

    if (empty($errors)) {
        if ($mode === 'register') {
            $st = $pdo->prepare('SELECT id FROM users WHERE email = ?');
            $st->execute([$email]);
            if ($st->fetch()) {
                $errors['email'] = 'Email này đã được đăng ký.';
            } else {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $ins = $pdo->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
                $ins->execute([$name, $email, $hash]);
                $_SESSION['user'] = ['id' => (int)$pdo->lastInsertId(), 'full_name' => $name, 'email' => $email];
                set_flash('ok', 'Đăng ký và lưu CSDL thành công.');
                header('Location: AuthForm.php?mode=register');
                exit;
            }
        } else {
            $st = $pdo->prepare('SELECT id, full_name, email, password_hash FROM users WHERE email = ?');
            $st->execute([$email]);
            $u = $st->fetch();
            if (!$u || !password_verify($pass, $u['password_hash'])) {
                $errors['pass'] = 'Email @hnmu.edu.vn hoặc mật khẩu không đúng.';
            } else {
                $_SESSION['user'] = ['id' => (int)$u['id'], 'full_name' => $u['full_name'], 'email' => $u['email']];
                set_flash('ok', 'Đăng nhập thành công.');
                header('Location: TopicForm.php');
                exit;
            }
        }
    }
}

$reg = $mode === 'register';
render_top('auth');
?>
<section class="view active">
  <div class="card auth-box">
    <div class="seg">
      <a href="AuthForm.php?mode=login" class="<?= !$reg ? 'active' : '' ?>">Đăng nhập</a>
      <a href="AuthForm.php?mode=register" class="<?= $reg ? 'active' : '' ?>">Đăng ký</a>
    </div>
    <h2 style="text-align:center;margin:0 0 6px;"><?= $reg ? 'Tạo tài khoản' : 'Chào mừng trở lại' ?></h2>
    <p style="text-align:center;margin:0 0 20px;color:var(--muted);font-size:13.5px;">Luyện tập trắc nghiệm theo chủ đề.</p>

    <?php if ($flash): ?><div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif; ?>

    <form method="post" action="AuthForm.php?mode=<?= e($mode) ?>" novalidate>
      <input type="hidden" name="mode" value="<?= e($mode) ?>" />
      <?php if ($reg): ?>
        <div class="field">
          <label for="aName">Họ và tên</label>
          <input id="aName" name="name" value="<?= e($old['name']) ?>" placeholder="Nguyễn Thị Như Quỳnh" required />
          <?php if (!empty($errors['name'])): ?><small class="err"><?= e($errors['name']) ?></small><?php endif; ?>
        </div>
      <?php endif; ?>
      <div class="field">
        <label for="aEmail">Email (@hnmu.edu.vn)</label>
        <input type="email" id="aEmail" name="email" value="<?= e($old['email']) ?>" placeholder="sinhvien@hnmu.edu.vn" required />
        <?php if (!empty($errors['email'])): ?><small class="err"><?= e($errors['email']) ?></small><?php endif; ?>
      </div>
      <div class="field">
        <label for="aPass">Mật khẩu</label>
        <input type="password" id="aPass" name="pass" placeholder="••••••••" required />
        <?php if (!empty($errors['pass'])): ?><small class="err"><?= e($errors['pass']) ?></small><?php endif; ?>
      </div>
      <button type="submit" class="btn btn-navy btn-full"><?= $reg ? 'Đăng ký →' : 'Đăng nhập →' ?></button>
    </form>
  </div>
</section>
<?php render_end(); ?>