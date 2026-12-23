
<?php
require_once __DIR__ . '/security.php';

// Lấy dữ liệu câu hỏi từ session
if (!isset($_SESSION['questions'])) {
    redirectTo('app.php');
}

$questions = &$_SESSION['questions'];

$topics = [
    'Lập trình Web',
    'Cơ sở dữ liệu',
    'Mạng máy tính',
    'Cấu trúc dữ liệu'
];

// Xử lý form POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    // Xóa câu hỏi
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);

        $oldCount = count($questions);

        $questions = array_values(array_filter(
            $questions,
            fn($q) => (int)$q['id'] !== $id
        ));

        if (count($questions) < $oldCount) {
            setFlash('success', 'Xóa câu hỏi thành công!');
        } else {
            setFlash('error', 'Không tìm thấy câu hỏi cần xóa.');
        }

        redirectTo('crud.php');
    }

    // Thêm hoặc sửa câu hỏi
    if ($action === 'save') {

        $id = (int)($_POST['id'] ?? 0);
        $topic = trim($_POST['topic'] ?? '');
        $q = trim($_POST['q'] ?? '');
        $a = trim($_POST['a'] ?? '');
        $b = trim($_POST['b'] ?? '');
        $c = trim($_POST['c'] ?? '');
        $d = trim($_POST['d'] ?? '');
        $ans = strtoupper(trim($_POST['ans'] ?? ''));

        $errors = [];

        if (!in_array($topic, $topics, true)) {
            $errors[] = 'Chủ đề không hợp lệ.';
        }

        if (mb_strlen($q) < 5) {
            $errors[] = 'Câu hỏi phải có ít nhất 5 ký tự.';
        }

        foreach ([
            'A' => $a,
            'B' => $b,
            'C' => $c,
            'D' => $d
        ] as $key => $value) {
            if ($value === '') {
                $errors[] = 'Đáp án ' . $key . ' không được để trống.';
            }
        }

        if (!in_array($ans, ['A', 'B', 'C', 'D'], true)) {
            $errors[] = 'Đáp án đúng không hợp lệ.';
        }

        if (empty($errors)) {

            $newData = [
                'topic' => $topic,
                'q' => $q,
                'a' => $a,
                'b' => $b,
                'c' => $c,
                'd' => $d,
                'ans' => $ans,
                'note' => 'Đã lưu từ chức năng CRUD.'
            ];

            if ($id > 0) {
                // Cập nhật câu hỏi
                $found = false;

                foreach ($questions as &$question) {
                    if ((int)$question['id'] === $id) {
                        $question = array_merge(
                            $question,
                            $newData
                        );
                        $found = true;
                        break;
                    }
                }
                unset($question);

                if ($found) {
                    setFlash('success', 'Cập nhật câu hỏi thành công!');
                } else {
                    setFlash('error', 'Không tìm thấy câu hỏi cần sửa.');
                }

            } else {
                // Thêm câu hỏi mới
                $ids = array_column($questions, 'id');

                $newId = empty($ids)
                    ? 1
                    : max($ids) + 1;

                $questions[] = array_merge(
                    ['id' => $newId],
                    $newData
                );

                setFlash('success', 'Thêm câu hỏi thành công!');
            }

            redirectTo('crud.php');
        }
    }
}

// Lọc và tìm kiếm bằng GET
$search = trim($_GET['search'] ?? '');
$selectedTopic = $_GET['topic'] ?? 'ALL';

if (
    $selectedTopic !== 'ALL' &&
    !in_array($selectedTopic, $topics, true)
) {
    $selectedTopic = 'ALL';
}

$rows = array_filter($questions, function ($question) use ($search, $selectedTopic) {

    $matchTopic = (
        $selectedTopic === 'ALL' ||
        $question['topic'] === $selectedTopic
    );

    $matchSearch = (
        $search === '' ||
        mb_stripos($question['q'], $search) !== false
    );

    return $matchTopic && $matchSearch;
});

// Lấy câu hỏi đang sửa
$editId = (int)($_GET['edit'] ?? 0);

$editing = null;

if ($editId > 0) {
    foreach ($questions as $question) {
        if ((int)$question['id'] === $editId) {
            $editing = $question;
            break;
        }
    }
}

$editing = $editing ?? [
    'id' => 0,
    'topic' => 'Lập trình Web',
    'q' => '',
    'a' => '',
    'b' => '',
    'c' => '',
    'd' => '',
    'ans' => 'A',
    'note' => ''
];

$flash = getFlash();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý câu hỏi</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="wrap">
    <div class="card">

        <h2>Quản lý ngân hàng câu hỏi (CRUD)</h2>

        <?php if ($flash): ?>
            <p style="color:<?= $flash['type'] === 'success' ? 'green' : 'red' ?>;">
                <?= e($flash['message']) ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div style="color:red;margin-bottom:12px;">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="crud-grid">

            <!-- Danh sách câu hỏi -->
            <div>
                <form method="GET" action="crud.php"
                      style="display:flex;gap:8px;margin-bottom:12px;">

                    <input
                        type="text"
                        name="search"
                        value="<?= e($search) ?>"
                        placeholder="Tìm câu hỏi..."
                        style="flex:1;padding:9px 12px;"
                    >

                    <select name="topic" style="width:170px;padding:9px 12px;">
                        <option value="ALL">Tất cả chủ đề</option>

                        <?php foreach ($topics as $topic): ?>
                            <option
                                value="<?= e($topic) ?>"
                                <?= $selectedTopic === $topic ? 'selected' : '' ?>
                            >
                                <?= e($topic) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" class="btn btn-navy">
                        Tìm
                    </button>
                </form>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Chủ đề</th>
                            <th>Câu hỏi</th>
                            <th>Đ/A</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="5">Không tìm thấy câu hỏi.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <td>#<?= (int)$row['id'] ?></td>
                                <td><?= e($row['topic']) ?></td>
                                <td><?= e($row['q']) ?></td>
                                <td><b><?= e($row['ans']) ?></b></td>
                                <td>
                                    <a
                                        class="btn btn-ghost"
                                        href="crud.php?edit=<?= (int)$row['id'] ?>"
                                    >
                                        Sửa
                                    </a>

                                    <form method="POST" action="crud.php"
                                          style="display:inline;"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa câu hỏi này?');">

                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">

                                        <button type="submit" class="btn btn-danger">
                                            Xóa
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Form thêm và sửa -->
            <form method="POST" action="crud.php"
                  style="border:1px solid var(--line);border-radius:10px;padding:16px;background:var(--bg);">

                <h3>
                    <?= $editing['id'] > 0
                        ? 'Sửa câu hỏi #' . (int)$editing['id']
                        : 'Thêm câu hỏi' ?>
                </h3>

                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" value="<?= (int)$editing['id'] ?>">

                <div class="field">
                    <label>Chủ đề</label>
                    <select name="topic">
                        <?php foreach ($topics as $topic): ?>
                            <option
                                value="<?= e($topic) ?>"
                                <?= $editing['topic'] === $topic ? 'selected' : '' ?>
                            >
                                <?= e($topic) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label>Câu hỏi</label>
                    <textarea name="q" rows="2" required><?= e($editing['q']) ?></textarea>
                </div>

                <?php foreach (['a', 'b', 'c', 'd'] as $key): ?>
                    <div class="field">
                        <label>Đáp án <?= strtoupper($key) ?></label>
                        <input
                            type="text"
                            name="<?= $key ?>"
                            value="<?= e($editing[$key]) ?>"
                            required
                        >
                    </div>
                <?php endforeach; ?>

                <div class="field">
                    <label>Đáp án đúng</label>
                    <select name="ans">
                        <?php foreach (['A', 'B', 'C', 'D'] as $answer): ?>
                            <option
                                value="<?= $answer ?>"
                                <?= $editing['ans'] === $answer ? 'selected' : '' ?>
                            >
                                <?= $answer ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-navy" style="flex:1;">
                        Lưu
                    </button>

                    <?php if ($editing['id'] > 0): ?>
                        <a href="crud.php" class="btn btn-ghost">
                            Hủy
                        </a>
                    <?php endif; ?>
                </div>
            </form>

        </div>

        <p style="margin-top:16px;">
            <a href="app.php">Quay lại trang chủ</a>
        </p>

    </div>
</div>
</body>
</html>
