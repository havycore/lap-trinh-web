<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$DB_HOST = '127.0.0.1';
$DB_PORT = '8889'; // Đổi thành 3306 nếu MAMP MySQL của bạn dùng 3306
$DB_NAME = 'quizz_btl';
$DB_USER = 'root';
$DB_PASS = 'root';

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Lỗi kết nối CSDL: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

const TOPICS = ['Lập trình Web', 'Cơ sở dữ liệu', 'Mạng máy tính', 'Cấu trúc dữ liệu'];

function e(?string $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function is_valid_hnmu_email(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL)
        && preg_match('/^[a-z0-9._%+-]+@hnmu\.edu\.vn$/i', trim($email)) === 1;
}

function current_user(): ?array {
    $u = $_SESSION['user'] ?? null;
    if (!is_array($u)) {
        unset($_SESSION['user']);
        return null;
    }
    return $u;
}

function set_flash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function pull_flash(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
