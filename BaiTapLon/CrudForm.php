<?php
require_once __DIR__ . '/index.php';

$search = trim($_GET['q'] ?? '');
$topicFilter = $_GET['topic'] ?? 'ALL';
if ($topicFilter !== 'ALL' && !in_array($topicFilter, TOPICS, true)) {
    $topicFilter = 'ALL';
}
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;

$errors = [];
$formData = [
    'id' => 0,
    'topic' => TOPICS[0],
    'question_text' => '',
    'opt_a' => '',
    'opt_b' => '',
    'opt_c' => '',
    'opt_d' => '',
    'correct_ans' => 'A',
    'note' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['act'] ?? '';

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare('DELETE FROM questions WHERE id = ?');
            $stmt->execute([$id]);
            if ($stmt->rowCount() > 0) {
                set_flash('ok', "Đã xóa câu hỏi #{$id}.");
            } else {
                set_flash('bad', 'Không tìm thấy câu hỏi cần xóa.');
            }
        } else {
            set_flash('bad', 'ID câu hỏi không hợp lệ.');
        }
        header('Location: CrudForm.php');
        exit;
    }

    $id = (int)($_POST['id'] ?? 0);
    $topic = trim($_POST['topic'] ?? '');
    $qText = trim($_POST['question_text'] ?? '');
    $a = trim($_POST['opt_a'] ?? '');
    $b = trim($_POST['opt_b'] ?? '');
    $c = trim($_POST['opt_c'] ?? '');
    $d = trim($_POST['opt_d'] ?? '');
    $ans = strtoupper(trim($_POST['correct_ans'] ?? ''));
    $note = 'Đã lưu từ chức năng CRUD.';

    $formData = [
        'id' => $id,
        'topic' => $topic,
        'question_text' => $qText,
        'opt_a' => $a,
        'opt_b' => $b,
        'opt_c' => $c,
        'opt_d' => $d,
        'correct_ans' => $ans,
        'note' => $note
    ];

    if (!in_array($topic, TOPICS, true)) {
        $errors[] = 'Chủ đề không hợp lệ.';
    }
    if (mb_strlen($qText) < 5) {
        $errors[] = 'Câu hỏi phải có ít nhất 5 ký tự.';
    }
    foreach (['A' => $a, 'B' => $b, 'C' => $c, 'D' => $d] as $key => $val) {
        if ($val === '') {
            $errors[] = "Đáp án {$key} không được để trống.";
        }
    }
    if (!in_array($ans, ['A', 'B', 'C', 'D'], true)) {
        $errors[] = 'Đáp án đúng không hợp lệ.';
    }

    if (empty($errors)) {
        if ($id > 0) {
            $stmt = $pdo->prepare(
                'UPDATE questions SET topic=?, question_text=?, opt_a=?, opt_b=?, opt_c=?, opt_d=?, correct_ans=?, note=? WHERE id=?'
            );
            $stmt->execute([$topic, $qText, $a, $b, $c, $d, $ans, $note, $id]);
            if ($stmt->rowCount() > 0) {
                set_flash('ok', "Đã cập nhật câu hỏi #{$id}.");
            } else {
                set_flash('bad', 'Không tìm thấy câu hỏi cần sửa hoặc dữ liệu không đổi.');
            }
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO questions (topic, question_text, opt_a, opt_b, opt_c, opt_d, correct_ans, note) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$topic, $qText, $a, $b, $c, $d, $ans, $note]);
            set_flash('ok', 'Đã thêm câu hỏi vào CSDL.');
        }
        header('Location: CrudForm.php');
        exit;
    }
}

$flash = pull_flash();
$sql = 'SELECT * FROM questions WHERE 1=1';
$params = [];
if ($topicFilter !== 'ALL') {
    $sql .= ' AND topic = ?';
    $params[] = $topicFilter;
}
if ($search !== '') {
    $sql .= ' AND question_text LIKE ?';
    $params[] = "%{$search}%";
}
$sql .= ' ORDER BY id DESC';
$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

$ed = $formData;
if (empty($errors) && $editId > 0) {
    $s = $pdo->prepare('SELECT * FROM questions WHERE id = ?');
    $s->execute([$editId]);
    if ($f = $s->fetch()) {
        $ed = $f;
    }
}

render_top('crud');
?>
<section class="view active">
  <div class="card">
    <h2 style="margin:0 0 14px;">Quản lý ngân hàng câu hỏi (CRUD - MySQL)</h2>
    <?php if ($flash): ?>
      <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
      <div class="flash flash-bad">
        <?php foreach ($errors as $err): ?>
          <div><?= e($err) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <div class="crud-grid">
      <div>
        <form method="get" action="CrudForm.php" style="display:flex;gap:8px;margin-bottom:12px;">
          <input name="q" value="<?= e($search) ?>" placeholder="Tìm câu hỏi..." style="flex:1;padding:9px 12px;border:1px solid var(--line);border-radius:8px;" />
          <select name="topic" style="width:170px;padding:9px 12px;border:1px solid var(--line);border-radius:8px;">
            <option value="ALL" <?= $topicFilter === 'ALL' ? 'selected' : '' ?>>Tất cả chủ đề</option>
            <?php foreach (TOPICS as $t): ?>
              <option value="<?= e($t) ?>" <?= $topicFilter === $t ? 'selected' : '' ?>><?= e($t) ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-navy" type="submit">Tìm</button>
        </form>
        <table>
          <thead>
            <tr><th>ID</th><th>Chủ đề</th><th>Câu hỏi</th><th>Đ/A</th><th>Thao tác</th></tr>
          </thead>
          <tbody>
            <?php if (empty($rows)): ?>
              <tr><td colspan="5">Không tìm thấy câu hỏi.</td></tr>
            <?php else: ?>
              <?php foreach ($rows as $r): ?>
                <tr>
                  <td>#<?= (int)$r['id'] ?></td>
                  <td><?= e($r['topic']) ?></td>
                  <td><?= e($r['question_text']) ?></td>
                  <td><b><?= e($r['correct_ans']) ?></b></td>
                  <td style="white-space:nowrap;">
                    <a class="btn btn-ghost" style="padding:4px 8px;font-size:12px;text-decoration:none;" href="CrudForm.php?edit=<?= (int)$r['id'] ?>">Sửa</a>
                    <form method="post" action="CrudForm.php" style="display:inline;" onsubmit="return confirm('Bạn có chắc muốn xóa câu hỏi này?');">
                      <input type="hidden" name="act" value="delete" />
                      <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                      <button type="submit" class="btn btn-danger" style="padding:4px 8px;font-size:12px;">Xóa</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <form method="post" action="CrudForm.php" style="border:1px solid var(--line);border-radius:10px;padding:16px;background:var(--bg);">
        <h3 style="margin:0 0 12px;"><?= (int)$ed['id'] > 0 ? 'Sửa câu hỏi #' . (int)$ed['id'] : 'Thêm câu hỏi' ?></h3>
        <input type="hidden" name="act" value="save" />
        <input type="hidden" name="id" value="<?= (int)$ed['id'] ?>" />
        <div class="field">
          <label>Chủ đề</label>
          <select name="topic">
            <?php foreach (TOPICS as $t): ?>
              <option value="<?= e($t) ?>" <?= $ed['topic'] === $t ? 'selected' : '' ?>><?= e($t) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>Câu hỏi</label>
          <textarea name="question_text" rows="2" required><?= e($ed['question_text']) ?></textarea>
        </div>
        <?php foreach (['opt_a' => 'A', 'opt_b' => 'B', 'opt_c' => 'C', 'opt_d' => 'D'] as $col => $label): ?>
          <div class="field">
            <label>Đáp án <?= $label ?></label>
            <input name="<?= $col ?>" value="<?= e($ed[$col]) ?>" required />
          </div>
        <?php endforeach; ?>
        <div class="field">
          <label>Đáp án đúng</label>
          <select name="correct_ans">
            <?php foreach (['A', 'B', 'C', 'D'] as $k): ?>
              <option value="<?= $k ?>" <?= $ed['correct_ans'] === $k ? 'selected' : '' ?>><?= $k ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div style="display:flex;gap:8px;">
          <button type="submit" class="btn btn-navy" style="flex:1;">Lưu</button>
          <?php if ((int)$ed['id'] > 0): ?>
            <a class="btn btn-ghost" style="text-decoration:none;" href="CrudForm.php">Hủy</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
    <p style="margin-top:16px;"><a href="index.php">Quay lại trang chủ</a></p>
  </div>
</section>
<?php render_end(); ?>