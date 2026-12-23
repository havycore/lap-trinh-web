
<?php
require_once __DIR__ . '/security.php';

// Khởi tạo ngân hàng câu hỏi trong session
if (!isset($_SESSION['questions'])) {
    $_SESSION['questions'] = [
        [
            'id' => 1,
            'topic' => 'Lập trình Web',
            'q' => 'Biến siêu toàn cục nào lưu dữ liệu gửi lên bằng POST trong PHP?',
            'a' => '$_GET',
            'b' => '$_POST',
            'c' => '$_FILES',
            'd' => '$_COOKIE',
            'ans' => 'B',
            'note' => '$_POST nhận dữ liệu gửi qua body.'
        ],
        [
            'id' => 2,
            'topic' => 'Lập trình Web',
            'q' => 'Hàm nào khởi tạo session trong PHP?',
            'a' => 'session_start()',
            'b' => 'init_session()',
            'c' => 'start_sess()',
            'd' => 'php_session()',
            'ans' => 'A',
            'note' => 'Gọi session_start() trước khi dùng $_SESSION.'
        ],
        [
            'id' => 3,
            'topic' => 'Cơ sở dữ liệu',
            'q' => 'Câu lệnh SQL nào dùng để truy vấn dữ liệu?',
            'a' => 'INSERT',
            'b' => 'UPDATE',
            'c' => 'SELECT',
            'd' => 'DELETE',
            'ans' => 'C',
            'note' => 'SELECT dùng để đọc dữ liệu.'
        ],
        [
            'id' => 4,
            'topic' => 'Mạng máy tính',
            'q' => 'Giao thức tầng Transport có kiểm soát kết nối?',
            'a' => 'UDP',
            'b' => 'TCP',
            'c' => 'IP',
            'd' => 'ARP',
            'ans' => 'B',
            'note' => 'TCP truyền tin cậy, có xác nhận.'
        ],
        [
            'id' => 5,
            'topic' => 'Cấu trúc dữ liệu',
            'q' => 'Cấu trúc nào hoạt động theo LIFO?',
            'a' => 'Queue',
            'b' => 'Tree',
            'c' => 'Stack',
            'd' => 'Graph',
            'ans' => 'C',
            'note' => 'Stack vào sau ra trước (LIFO).'
        ]
    ];
}

$flash = getFlash();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý trắc nghiệm</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrap">
    <div class="card">
        <h1>Hệ thống trắc nghiệm theo chủ đề</h1>

        <?php if ($flash): ?>
            <p>
                <?= e($flash['message']) ?>
            </p>
        <?php endif; ?>

        <p>Chào mừng bạn đến với hệ thống luyện tập trắc nghiệm.</p>

        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="crud.php" class="btn btn-navy">
                Quản lý câu hỏi
            </a>

            <a href="chude.php" class="btn btn-ghost">
                Chọn chủ đề
            </a>

            <a href="dangnhap.php" class="btn btn-ghost">
                Đăng nhập
            </a>
        </div>
    </div>
</div>

</body>
</html>
