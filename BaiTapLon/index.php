
<?php
require_once __DIR__ . '/security.php';

if (!isset($_SESSION['questions'])) {
    $_SESSION['questions'] = [
        [
            'id' => 1,
            'topic' => 'Lập trình Web',
            'q' => 'HTML là viết tắt của cụm từ nào?',
            'A' => 'HyperText Markup Language',
            'B' => 'HighText Machine Language',
            'C' => 'HyperTool Multi Language',
            'D' => 'HomeText Markup Language',
            'answer' => 'A'
        ],
        [
            'id' => 2,
            'topic' => 'Cơ sở dữ liệu',
            'q' => 'SQL được sử dụng chủ yếu để làm gì?',
            'A' => 'Thiết kế hình ảnh',
            'B' => 'Quản lý và truy vấn dữ liệu',
            'C' => 'Chỉnh sửa video',
            'D' => 'Lập trình giao diện',
            'answer' => 'B'
        ],
        [
            'id' => 3,
            'topic' => 'Mạng máy tính',
            'q' => 'Internet là gì?',
            'A' => 'Một hệ điều hành',
            'B' => 'Một ngôn ngữ lập trình',
            'C' => 'Mạng lưới kết nối các mạng máy tính',
            'D' => 'Một phần mềm văn phòng',
            'answer' => 'C'
        ],
        [
            'id' => 4,
            'topic' => 'Cấu trúc dữ liệu',
            'q' => 'Cấu trúc dữ liệu Stack hoạt động theo nguyên tắc nào?',
            'A' => 'FIFO',
            'B' => 'LIFO',
            'C' => 'FILO và FIFO',
            'D' => 'Không có nguyên tắc',
            'answer' => 'B'
        ],
        [
            'id' => 5,
            'topic' => 'Lập trình Web',
            'q' => 'CSS có chức năng chính là gì?',
            'A' => 'Quản lý cơ sở dữ liệu',
            'B' => 'Xử lý máy chủ',
            'C' => 'Tạo cấu trúc trang web',
            'D' => 'Định dạng và trình bày giao diện',
            'answer' => 'D'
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
    <title>QUIZZ TRẮC NGHIỆM THEO CHỦ ĐỀ</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>

<header class="topbar">
    <div class="brand">
        <span class="logo">Q</span>
        QUIZZ TRẮC NGHIỆM THEO CHỦ ĐỀ
    </div>

    <nav class="nav">
        <a href="dangnhap.php">Đăng nhập</a>
        <a href="chude.php">Chọn chủ đề</a>
        <a href="quiz.php">Làm bài</a>
        <a href="ketqua.php">Kết quả</a>
        <a href="crud.php">Quản lý CRUD</a>
    </nav>

    <div class="chip">
        Chưa đăng nhập
    </div>
</header>

<main class="wrap">

    <?php if ($flash): ?>
        <div class="alert <?= e($flash['type']) ?>">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>

    <section class="view active">
        <div class="card">
            <h1>Chào mừng đến với Quiz!</h1>

            <p>
                Hệ thống trắc nghiệm theo chủ đề giúp bạn ôn tập
                kiến thức và kiểm tra kết quả học tập.
            </p>

            <div class="actions">
                <a href="dangnhap.php" class="btn btn-navy">
                    Đăng nhập
                </a>

                <a href="chude.php" class="btn btn-ghost">
                    Chọn chủ đề
                </a>

                <a href="crud.php" class="btn btn-ghost">
                    Quản lý câu hỏi
                </a>
            </div>
        </div>
    </section>

</main>

</body>
</html>
