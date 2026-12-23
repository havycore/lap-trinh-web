<?php
// Khởi tạo các biến lưu trữ dữ liệu, thông báo lỗi và trạng thái
$mode = $_POST['mode'] ?? 'register';
$name = '';
$user = '';
$pass = '';
$errors = [];
$successMsg = '';
$currentUser = 'quynh@hnmu.edu.vn';

// Hàm chuẩn hóa dữ liệu đầu vào
function chuanHoa($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

// Hàm mã hóa dữ liệu trước khi hiển thị ra HTML để chống XSS
function e($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Xử lý khi người dùng bấm nút Submit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['mode'] ?? 'login';
    $name = chuanHoa($_POST['name'] ?? '');
    $user = chuanHoa($_POST['user'] ?? '');
    $pass = $_POST['pass'] ?? '';

    // 1. Kiểm tra trường Họ và tên (chỉ kiểm tra khi ở chế độ Đăng ký)
    if ($mode === 'register') {
        if ($name === '') {
            $errors['name'] = 'Vui lòng nhập họ và tên.';
        } elseif (mb_strlen($name, 'UTF-8') < 2 || mb_strlen($name, 'UTF-8') > 50) {
            $errors['name'] = 'Họ và tên phải từ 2 đến 50 ký tự.';
        } elseif (!preg_match('/^[\p{L}\s]+$/u', $name)) {
            $errors['name'] = 'Họ và tên chỉ được chứa chữ cái và khoảng trắng.';
        }
    }

    // 2. Kiểm tra trường Email / Tên đăng nhập
    if ($user === '') {
        $errors['user'] = 'Vui lòng nhập Email hoặc Tên đăng nhập.';
    } elseif (mb_strlen($user, 'UTF-8') < 4 || mb_strlen($user, 'UTF-8') > 100) {
        $errors['user'] = 'Email / Tên đăng nhập phải từ 4 đến 100 ký tự.';
    } elseif (strpos($user, '@') !== false && !filter_var($user, FILTER_VALIDATE_EMAIL)) {
        $errors['user'] = 'Định dạng Email không hợp lệ (ví dụ: sinhvien@hnmu.edu.vn).';
    } elseif (strpos($user, '@') === false && !preg_match('/^[a-zA-Z0-9_.-]+$/', $user)) {
        $errors['user'] = 'Tên đăng nhập không được chứa khoảng trắng hoặc ký tự đặc biệt.';
    }

    // 3. Kiểm tra trường Mật khẩu
    if ($pass === '') {
        $errors['pass'] = 'Vui lòng nhập mật khẩu.';
    } elseif (strlen($pass) < 6 || strlen($pass) > 32) {
        $errors['pass'] = 'Mật khẩu phải có độ dài từ 6 đến 32 ký tự.';
    }

    // 4. Nếu không có lỗi -> Xử lý thành công
    if (empty($errors)) {
        $actionText = ($mode === 'register') ? 'Đăng ký' : 'Đăng nhập';
        $displayName = ($mode === 'register' && $name !== '') ? "$name ($user)" : $user;
        $successMsg = "$actionText thành công! Xin chào, " . e($displayName);
        $currentUser = $user;
        $pass = '';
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
        :root {
            --navy: #0f172a;
            --navy-light: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --bg: #f4f6f9;
            --danger: #dc2626;
            --success-bg: #dcfce7;
            --success-text: #166534;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; }
        body { background-color: var(--bg); color: #0f172a; min-height: 100vh; display: flex; flex-direction: column; }

        .navbar {
            background-color: var(--navy);
            color: #fff;
            height: 56px;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .nav-brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 14px; letter-spacing: 0.3px; }
        .brand-logo { background: #fff; color: var(--navy); width: 24px; height: 24px; border-radius: 5px; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 14px; }
        .nav-links { display: flex; align-items: center; gap: 8px; }
        .nav-links a { color: #cbd5e1; text-decoration: none; font-size: 13px; padding: 6px 14px; border-radius: 6px; font-weight: 500; transition: 0.2s; }
        .nav-links a:hover { color: #fff; background: rgba(255,255,255,0.08); }
        .nav-links a.active { background: #fff; color: var(--navy); font-weight: 600; }
        .nav-user { background: var(--navy-light); border: 1px solid #334155; color: #e2e8f0; padding: 6px 14px; border-radius: 20px; font-size: 12.5px; }

        .main-container { flex: 1; display: flex; justify-content: center; align-items: flex-start; padding: 48px 16px 40px; }

        .card.auth-box {
            background: #fff;
            width: 100%;
            max-width: 420px;
            padding: 28px 32px 32px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #eef2f6;
        }

        .seg { display: flex; border-bottom: 1px solid var(--border); margin-bottom: 24px; }
        .seg button {
            flex: 1;
            background: none;
            border: none;
            border-bottom: 2px solid transparent;
            padding: 10px 0;
            font-size: 14px;
            font-weight: 600;
            color: var(--muted);
            cursor: pointer;
            margin-bottom: -1px;
            transition: 0.2s;
        }
        .seg button.active { color: var(--navy); border-bottom-color: var(--navy); }

        .auth-title { text-align: center; font-size: 22px; font-weight: 700; margin-bottom: 6px; color: #0f172a; }
        .auth-sub { text-align: center; color: var(--muted); font-size: 13.5px; margin-bottom: 22px; }
        
        .alert-success {
            background: var(--success-bg);
            color: var(--success-text);
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13.5px;
            margin-bottom: 18px;
            border: 1px solid #bbf7d0;
            word-break: break-word;
        }

        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #1e293b; }
        .field input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }
        .field input:focus { border-color: var(--navy); }
        .field input.is-invalid { border-color: var(--danger); background-color: #fef2f2; }
        .error-text { color: var(--danger); font-size: 12.5px; margin-top: 5px; display: block; }

        .btn-navy {
            width: 100%;
            padding: 12px;
            background: var(--navy);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
            transition: background 0.2s;
        }
        .btn-navy:hover { background: #1e293b; }
    </style>
</head>
<body>

    <header class="navbar">
        <div class="nav-brand">
            <span class="brand-logo">Q</span>
            <span>QUIZZ TRẮC NGHIỆM THEO CHỦ ĐỀ</span>
        </div>
        <nav class="nav-links">
            <a href="#" class="active">Đăng nhập</a>
            <a href="#">Chọn chủ đề</a>
            <a href="#">Làm bài</a>
            <a href="#">Kết quả</a>
            <a href="#">Quản lý CRUD</a>
        </nav>
        <div class="nav-user">Xin chào, <?= e($currentUser) ?></div>
    </header>

    <main class="main-container">
        <div class="card auth-box">
            <div class="seg">
                <button type="button" id="btnTabLogin" class="<?= $mode === 'login' ? 'active' : '' ?>" onclick="switchMode('login')">Đăng nhập</button>
                <button type="button" id="btnTabRegister" class="<?= $mode === 'register' ? 'active' : '' ?>" onclick="switchMode('register')">Đăng ký</button>
            </div>

            <h2 class="auth-title" id="formTitle"><?= $mode === 'register' ? 'Tạo tài khoản' : 'Chào mừng trở lại' ?></h2>
            <p class="auth-sub">Luyện tập trắc nghiệm theo chủ đề.</p>

            <?php if ($successMsg !== ''): ?>
                <div class="alert-success"><?= $successMsg ?></div>
            <?php endif; ?>

            <form method="POST" action="" novalidate>
                <input type="hidden" name="mode" id="modeInput" value="<?= e($mode) ?>">

                <div class="field" id="nameField" style="<?= $mode === 'register' ? '' : 'display:none;' ?>">
                    <label for="aName">Họ và tên</label>
                    <input type="text" id="aName" name="name"
                           value="<?= e($name) ?>"
                           class="<?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                           placeholder="Nguyễn Thị Như Quỳnh">
                    <?php if (isset($errors['name'])): ?>
                        <span class="error-text"><?= e($errors['name']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label for="aUser">Email / Tên đăng nhập</label>
                    <input type="text" id="aUser" name="user"
                           value="<?= e($user) ?>"
                           class="<?= isset($errors['user']) ? 'is-invalid' : '' ?>"
                           placeholder="sinhvien@hnmu.edu.vn">
                    <?php if (isset($errors['user'])): ?>
                        <span class="error-text"><?= e($errors['user']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label for="aPass">Mật khẩu</label>
                    <input type="password" id="aPass" name="pass"
                           value="<?= e($pass) ?>"
                           class="<?= isset($errors['pass']) ? 'is-invalid' : '' ?>"
