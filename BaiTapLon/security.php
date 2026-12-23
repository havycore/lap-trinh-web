
<?php

// Khởi tạo session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hàm chống XSS khi hiển thị dữ liệu
function e($value) {
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Lưu thông báo flash vào session
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

// Lấy thông báo flash và xóa sau khi lấy
function getFlash() {
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

// Chuyển hướng sau khi xử lý POST (PRG)
function redirectTo($url) {
    header("Location: " . $url);
    exit;
}

?>
