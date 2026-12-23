<?php
session_start();

function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

$active_tab = ($_GET['tab'] ?? 'login') === 'register' ? 'register' : 'login';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $active_tab = ($_POST['form_type'] ?? 'login') === 'register' ? 'register' : 'login';
}

$errors = [];
$old = ['login_email' => '', 'reg_fullname' => '', 'reg_email' => ''];
$flash_success = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_type = $_POST['form_type'] ?? '';

    if ($form_type === 'login') {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $old['login_email'] = $email;

        if ($email === '') $errors['login_email'] = 'Vui lòng nhập email.';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['login_email'] = 'Email không hợp lệ.';

        if ($password === '') $errors['login_password'] = 'Vui lòng nhập mật khẩu.';
        elseif (strlen($password) < 6) $errors['login_password'] = 'Mật khẩu tối thiểu 6 ký tự.';

        if (empty($errors)) {
            $_SESSION['user'] = $email;
            $_SESSION['flash_success'] = 'Đăng nhập thành công! Chào mừng ' . e($email);
            header('Location: dangnhap.php?tab=login');
            exit;
        }
    } elseif ($form_type === 'register') {
        $fullname = trim(preg_replace('/\s+/', ' ', $_POST['fullname'] ?? ''));
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $old['reg_fullname'] = $fullname;
        $old['reg_email'] = $email;

        if ($fullname === '') $errors['reg_fullname'] = 'Vui lòng nhập họ và tên.';
        elseif (mb_strlen($fullname) < 2 || mb_strlen($fullname) > 50) $errors['reg_fullname'] = 'Họ tên từ 2 đến 50 ký tự.';

        if ($email === '') $errors['reg_email'] = 'Vui lòng nhập email.';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['reg_email'] = 'Email không đúng định dạng.';

        if ($password === '') $errors['reg_password'] = 'Vui lòng nhập mật khẩu.';
        elseif (strlen($password) < 6) $errors['reg_password'] = 'Mật khẩu tối thiểu 6 ký tự.';

        if ($confirm === '') $errors['reg_confirm'] = 'Vui lòng xác nhận mật khẩu.';
        elseif ($password !== $confirm) $errors['reg_confirm'] = 'Mật khẩu xác nhận không khớp.';

        if (empty($errors)) {
            $_SESSION['flash_success'] = 'Tạo tài khoản thành công cho ' . e($fullname) . '! Hãy đăng nhập.';
            header('Location: dangnhap.php?tab=login');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quizz Trắc Nghiệm Theo Chủ Đề</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; margin: 0; }
        .navbar { background: #111827; color: #fff; padding: 12px 30px; display: flex; justify-content: space-between; align-items: center; }
        .nav-links a { color: #d1d5db; text-decoration: none; padding: 8px 14px; border-radius: 6px; font-size: 14px; }
        .nav-links a.active { background: #fff; color: #111827; font-weight: bold; }
        .card { background: #fff; max-width: 420px; margin: 50px auto; padding: 28px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .tabs { display: flex; border-bottom: 1px solid #e5e7eb; margin-bottom: 20px; }
        .tab-btn { flex: 1; text-align: center; padding: 10px; text-decoration: none; color: #6b7280; border-bottom: 2px solid transparent; }
        .tab-btn.active { color: #111827; font-weight: bold; border-bottom-color: #111827; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; }
        .error { color: #dc2626; font-size: 12px; margin-top: 4px; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; font-size: 13px; margin-bottom: 15px; }
        .btn { width: 100%; padding: 11px; background: #111827; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div><strong>QUIZZ TRẮC NGHIỆM THEO CHỦ ĐỀ</strong></div>
        <div class="nav-links">
            <a href="dangnhap.php" class="active">Đăng nhập</a>
            <a href="formchudebtl.php">Chọn chủ đề</a>
            <a href="app.php">Làm bài</a>
            <a href="ResultForm.php">Kết quả</a>
            <a href="CrudForm.php">Quản lý CRUD</a>
        </div>
        <div><?= isset($_SESSION['user']) ? 'Xin chào, ' . e($_SESSION['user']) : 'Chưa đăng nhập' ?></div>
    </nav>

    <div class="card">
        <div class="tabs">
            <a href="dangnhap.php?tab=login" class="tab-btn <?= $active_tab === 'login' ? 'active' : '' ?>">Đăng nhập</a>
            <a href="dangnhap.php?tab=register" class="tab-btn <?= $active_tab === 'register' ? 'active' : '' ?>">Đăng ký</a>
        </div>

        <?php if ($flash_success !== ''): ?>
            <div class="success"><?= $flash_success ?></div>
        <?php endif; ?>

        <?php if ($active_tab === 'login'): ?>
            <h2 style="text-align:center;margin-bottom:15px;">Đăng nhập</h2>
            <form method="POST" action="dangnhap.php?tab=login" novalidate>
                <input type="hidden" name="form_type" value="login">
                <div class="form-group">
                    <label>Email / Tên đăng nhập</label>
                    <input type="text" name="email" value="<?= e($old['login_email']) ?>">
                    <?php if (!empty($errors['login_email'])): ?><div class="error"><?= e($errors['login_email']) ?></div><?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Mật khẩu</label>
                    <input type="password" name="password">
                    <?php if (!empty($errors['login_password'])): ?><div class="error"><?= e($errors['login_password']) ?></div><?php endif; ?>
                </div>
                <button type="submit" class="btn">Đăng nhập</button>
            </form>
        <?php else: ?>
            <h2 style="text-align:center;margin-bottom:15px;">Tạo tài khoản</h2>
            <form method="POST" action="dangnhap.php?tab=register" novalidate>
                <input type="hidden" name="form_type" value="register">
                <div class="form-group">
                    <label>Họ và tên</label>
                    <input type="text" name="fullname" value="<?= e($old['reg_fullname']) ?>">
                    <?php if (!empty($errors['reg_fullname'])): ?><div class="error"><?= e($errors['reg_fullname']) ?></div><?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Email / Tên đăng nhập</label>
                    <input type="text" name="email" value="<?= e($old['reg_email']) ?>">
                    <?php if (!empty($errors['reg_email'])): ?><div class="error"><?= e($errors['reg_email']) ?></div><?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Mật khẩu</label>
                    <input type="password" name="password">
                    <?php if (!empty($errors['reg_password'])): ?><div class="error"><?= e($errors['reg_password']) ?></div><?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Xác nhận mật khẩu</label>
                    <input type="password" name="confirm_password">
                    <?php if (!empty($errors['reg_confirm'])): ?><div class="error"><?= e($errors['reg_confirm']) ?></div><?php endif; ?>
                </div>
                <button type="submit" class="btn">Đăng ký tài khoản</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
