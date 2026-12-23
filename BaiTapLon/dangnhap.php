<?php
session_start();

// Hàm chống XSS an toàn khi in dữ liệu ra HTML
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

// Xác định tab đang mở ('login' hoặc 'register')
$active_tab = $_GET['tab'] ?? 'login';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $active_tab = $_POST['form_type'] ?? 'login';
}

// Khởi tạo biến lưu lỗi và dữ liệu cũ (sticky form)
$errors = [];
$old = [
    'login_email' => '',
    'reg_fullname' => '',
    'reg_email' => ''
];

// Lấy thông báo thành công từ Session (PRG)
$flash_success = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);

// Xử lý khi người dùng bấm nút Submit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_type = $_POST['form_type'] ?? '';

    if ($form_type === 'login') {
        // --- XỬ LÝ FORM ĐĂNG NHẬP ---
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $old['login_email'] = $email;

        if ($email === '') {
            $errors['login_email'] = 'Vui lòng nhập email hoặc tên đăng nhập.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['login_email'] = 'Định dạng email không hợp lệ.';
        }

        if ($password === '') {
            $errors['login_password'] = 'Vui lòng nhập mật khẩu.';
        } elseif (strlen($password) < 6) {
            $errors['login_password'] = 'Mật khẩu phải có ít nhất 6 ký tự.';
        }

        if (empty($errors)) {
            $_SESSION['user'] = $email;
            $_SESSION['flash_success'] = 'Đăng nhập thành công! Chào mừng ' . e($email);
            header('Location: dangnhap.php?tab=login');
            exit;
        }
    } elseif ($form_type === 'register') {
        // --- XỬ LÝ FORM ĐĂNG KÝ ---
        $fullname = trim(preg_replace('/\s+/', ' ', $_POST['fullname'] ?? ''));
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        $old['reg_fullname'] = $fullname;
        $old['reg_email'] = $email;

        if ($fullname === '') {
            $errors['reg_fullname'] = 'Vui lòng nhập họ và tên.';
        } elseif (mb_strlen($fullname) < 2 || mb_strlen($fullname) > 50) {
            $errors['reg_fullname'] = 'Họ và tên phải từ 2 đến 50 ký tự.';
        }

        if ($email === '') {
            $errors['reg_email'] = 'Vui lòng nhập email.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['reg_email'] = 'Địa chỉ email không đúng định dạng.';
        }

        if ($password === '') {
            $errors['reg_password'] = 'Vui lòng nhập mật khẩu.';
        } elseif (strlen($password) < 6) {
            $errors['reg_password'] = 'Mật khẩu phải từ 6 ký tự trở lên.';
        }

        if ($confirm_password === '') {
            $errors['reg_confirm'] = 'Vui lòng xác nhận lại mật khẩu.';
        } elseif ($password !== $confirm_password) {
            $errors['reg_confirm'] = 'Mật khẩu xác nhận không khớp.';
        }

        if (empty($errors)) {
            $_SESSION['flash_success'] = 'Tạo tài khoản thành công cho ' . e($fullname) . '! Bạn có thể đăng nhập ngay.';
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quizz Trắc Nghiệm Theo Chủ Đề</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f3f4f6; color: #1f2937; }

        /* Navbar đồng bộ với giao diện nhóm */
        .navbar {
            background-color: #111827;
            color: #fff;
            padding: 12px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 15px; letter-spacing: 0.5px; }
        .brand-logo { background: #fff; color: #111827; width: 24px; height: 24px; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-weight: 800; }
        .nav-links { display: flex; gap: 8px; }
        .nav-links a { color: #d1d5db; text-decoration: none; padding: 8px 14px; border-radius: 6px; font-size: 14px; transition: 0.2s; }
        .nav-links a:hover { background-color: #374151; color: #fff; }
        .nav-links a.active { background-color: #fff; color: #111827; font-weight: 600; }
        .user-badge { background-color: #1f2937; border: 1px solid #374151; padding: 6px 14px; border-radius: 20px; font-size: 13px; color: #e5e7eb; }

        /* Khung Card Form */
        .main-wrapper { display: flex; justify-content: center; padding: 50px 16px; }
        .auth-card { background: #fff; width: 100%; max-width: 440px; border-radius: 14px; box-shadow: 0 10px 25px rgba(0,0,0,0.06); padding: 28px 32px; }

        /* Tabs chuyển đổi */
        .tabs { display: flex; border-bottom: 1px solid #e5e7eb; margin-bottom: 24px; }
        .tab-btn { flex: 1; text-align: center; padding: 12px; cursor: pointer; font-size: 14px; font-weight: 500; color: #6b7280; border-bottom: 2px solid transparent; transition: 0.2s; }
        .tab-btn.active { color: #111827; font-weight: 600; border-bottom-color: #111827; }

        .form-header { text-align: center; margin-bottom: 22px; }
        .form-header h2 { font-size: 22px; font-weight: 700; color: #111827; margin-bottom: 6px; }
        .form-header p { font-size: 13px; color: #6b7280; }

        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
        .form-group input { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; }
        .form-group input:focus { border-color: #111827; }

        .error-text { color: #dc2626; font-size: 12px; margin-top: 5px; }
        .alert-success { background-color: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 18px; border: 1px solid #bbf7d0; }

        .btn-submit { width: 100%; padding: 11px; background-color: #111827; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; margin-top: 6px; transition: background 0.2s; }
        .btn-submit:hover { background-color: #374151; }

        .hidden { display: none; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="brand">
            <span class="brand-logo">Q</span>
            <span>QUIZZ TRẮC NGHIỆM THEO CHỦ ĐỀ</span>
        </div>
        <div class="nav-links">
            <a href="dangnhap.php" class="active">Đăng nhập</a>
            <a href="formchudebtl.php">Chọn chủ đề</a>
            <a href="app.php">Làm bài</a>
            <a href="ResultForm.php">Kết quả</a>
            <a href="CrudForm.php">Quản lý CRUD</a>
        </div>
        <div class="user-badge">
            <?= isset($_SESSION['user']) ? 'Xin chào, ' . e($_SESSION['user']) : 'Chưa đăng nhập' ?>
        </div>
    </nav>

    <div class="main-wrapper">
        <div class="auth-card">
            <div class="tabs">
                <div class="tab-btn <?= $active_tab === 'login' ? 'active' : '' ?>" onclick="switchTab('login')">Đăng nhập</div>
                <div class="tab-btn <?= $active_tab === 'register' ? 'active' : '' ?>" onclick="switchTab('register')">Đăng ký</div>
            </div>

            <?php if ($flash_success !== ''): ?>
                <div class="alert-success"><?= $flash_success ?></div>
            <?php endif; ?>

            <!-- FORM ĐĂNG NHẬP -->
            <div id="panel-login" class="<?= $active_tab === 'login' ? '' : 'hidden' ?>">
                <div class="form-header">
                    <h2>Đăng nhập</h2>
                    <p>Luyện tập trắc nghiệm theo chủ đề.</p>
                </div>
                <form method="POST" action="dangnhap.php?tab=login" novalidate>
                    <input type="hidden" name="form_type" value="login">
                    
                    <div class="form-group">
                        <label for="login_email">Email / Tên đăng nhập</label>
                        <input type="text" id="login_email" name="email" placeholder="Nhập email của bạn" value="<?= e($old['login_email']) ?>">
                        <?php if (!empty($errors['login_email'])): ?>
                            <div class="error-text"><?= e($errors['login_email']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="login_password">Mật khẩu</label>
                        <input type="password" id="login_password" name="password" placeholder="Nhập mật khẩu">
                        <?php if (!empty($errors['login_password'])): ?>
                            <div class="error-text"><?= e($errors['login_password']) ?></div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn-submit">Đăng nhập</button>
                </form>
            </div>

            <!-- FORM ĐĂNG KÝ -->
            <div id="panel-register" class="<?= $active_tab === 'register' ? '' : 'hidden' ?>">
                <div class="form-header">
                    <h2>Tạo tài khoản</h2>
                    <p>Luyện tập trắc nghiệm theo chủ đề.</p>
                </div>
                <form method="POST" action="dangnhap.php?tab=register" novalidate>
                    <input type="hidden" name="form_type" value="register">

                    <div class="form-group">
                        <label for="reg_fullname">Họ và tên</label>
