<?php
require_once __DIR__ . '/index.php';

$search = trim($_GET['q'] ?? '');
$topicFilter = in_array($_GET['topic'] ?? 'ALL', array_merge(['ALL'], TOPICS), true) ? ($_GET['topic'] ?? 'ALL') : 'ALL';
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['act'] ?? '') === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare('DELETE FROM questions WHERE id = ?')->execute([$id]);
            set_flash('ok', "Đã xóa câu hỏi #{$id}.");
        }
        header('Location: CrudForm.php');
        exit;
    }
    $id = (int)($_POST['id'] ?? 0);
    $topic = in_array($_POST['topic'] ?? '', TOPICS, true) ? $_POST['topic'] : TOPICS[0];
    $qText = trim($_POST['question_text'] ?? '');
    $a = trim($_POST['opt_a'] ?? ''); $b = trim($_POST['opt_b'] ?? '');
    $c = trim($_POST['opt_c'] ?? ''); $d = trim($_POST['opt_d'] ?? '');
    $ans = in_array($_POST['correct_ans'] ?? 'A', ['A','B','C','D'], true) ? $_POST['correct_ans'] : 'A';
    $note = trim($_POST['note'] ?? 'Đã lưu từ CRUD.');

    if ($qText === '' || $a === '' || $b === '' || $c === '' || $d === '') {
        set_flash('bad', 'Vui lòng nhập đầy đủ câu hỏi và 4 đáp án.');
    } elseif ($id > 0) {
        $pdo->prepare('UPDATE questions SET topic=?,question_text=?,opt_a=?,opt_b=?,opt_c=?,opt_d=?,correct_ans=?,note=? WHERE id=?')
            ->execute([$topic, $qText, $a, $b, $c, $d, $ans, $note, $id]);
        set_flash('ok', "Đã cập nhật câu hỏi #{$id}.");
    } else {
        $pdo->prepare('INSERT INTO questions (topic,question_text,opt_a,opt_b,opt_c,opt_d,correct_ans,note) VALUES (?,?,?,?,?,?,?,?)')
            ->execute([$topic, $qText, $a, $b, $c, $d, $ans, $note]);
        set_flash('ok', 'Đã thêm câu hỏi vào CSDL.');
    }
    header('Location: CrudForm.php');
    exit;
}

$flash = pull_flash();
$sql = 'SELECT * FROM questions WHERE 1=1'; $params = [];
if ($topicFilter !== 'ALL') { $sql .= ' AND topic = ?'; $params[] = $topicFilter; }
if ($search !== '') { $sql .= ' AND question_text LIKE ?'; $params[] = "%{$search}%"; }
$sql .= ' ORDER BY id DESC';
$st = $pdo->prepare($sql); $st->execute($params); $rows = $st->fetchAll();

$ed = ['id'=>0,'topic'=>TOPICS[0],'question_text'=>'','opt_a'=>'','opt_b'=>'','opt_c'=>'','opt_d'=>'','correct_ans'=>'A','note'=>''];
if ($editId > 0) {
    $s = $pdo->prepare('SELECT * FROM questions WHERE id = ?'); $s->execute([$editId]);
    if ($f = $s->fetch()) $ed = $f;
}

render_top('crud');
?>
<section class="view active">
  <div class="card">
    <h2 style="margin:0 0 14px;">Quản lý ngân hàng câu hỏi (CRUD - MySQL)</h2>
    <?php if ($flash): ?><div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif; ?>
    <div class="crud-grid">
      <div>
        <form method="get" action="CrudForm.php" style="display:flex;gap:8px;margin-bottom:12px;">
          <input name="q" value="<?= e($search) ?>" placeholder="Tìm câu hỏi..." style="flex:1;padding:9px 12px;border:1px solid var(--line);border-radius:8px;" />
          <select name="topic" style="width:170px;padding:9px 12px;border:1px solid var(--line);border-radius:8px;">
            <option value="ALL" <?= $topicFilter==='ALL'?'selected':'' ?>>Tất cả chủ đề</option>
            <?php foreach (TOPICS as $t): ?><option <?= $topicFilter===$t?'selected':'' ?>><?= e($t) ?></option><?php endforeach; ?>
          </select>
          <button class="btn btn-ghost" type="submit">Lọc</button>
        </form>
        <table>
          <thead><tr><th>ID</th><th>Chủ đề</th><th>Câu hỏi</th><th>Đ/A</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td>#<?= (int)$r['id'] ?></td><td><?= e($r['topic']) ?></td><td><?= e($r['question_text']) ?></td><td><b><?= e($r['correct_ans']) ?></b></td>
                <td style="white-space:nowrap;">
                  <a class="btn btn-ghost" style="padding:4px 8px;font-size:12px;text-decoration:none;" href="CrudForm.php?edit=<?= (int)$r['id'] ?>">Sửa</a>
                  <form method="post" action="CrudForm.php" style="display:inline;" onsubmit="return confirm('Xóa câu hỏi này?');">
                    <input type="hidden" name="act" value="delete" /><input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                    <button type="submit" class="btn btn-danger" style="padding:4px 8px;font-size:12px;">Xóa</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <form method="post" action="CrudForm.php" style="border:1px solid var(--line);border-radius:10px;padding:16px;background:var(--bg);">
        <h3 style="margin:0 0 12px;"><?= $ed['id'] ? 'Sửa #' . (int)$ed['id'] : 'Thêm câu hỏi' ?></h3>
        <input type="hidden" name="act" value="save" /><input type="hidden" name="id" value="<?= (int)$ed['id'] ?>" />
        <div class="field"><label>Chủ đề</label><select name="topic"><?php foreach (TOPICS as $t): ?><option <?= $ed['topic']===$t?'selected':'' ?>><?= e($t) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label>Câu hỏi</label><textarea name="question_text" rows="2" required><?= e($ed['question_text']) ?></textarea></div>
        <div class="field"><label>Đáp án A</label><input name="opt_a" value="<?= e($ed['opt_a']) ?>" required /></div>
        <div class="field"><label>Đáp án B</label><input name="opt_b" value="<?= e($ed['opt_b']) ?>" required /></div>
        <div class="field"><label>Đáp án C</label><input name="opt_c" value="<?= e($ed['opt_c']) ?>" required /></div>
        <div class="field"><label>Đáp án D</label><input name="opt_d" value="<?= e($ed['opt_d']) ?>" required /></div>
        <div class="field"><label>Đáp án đúng</label><select name="correct_ans"><?php foreach (['A','B','C','D'] as $k): ?><option <?= $ed['correct_ans']===$k?'selected':'' ?>><?= $k ?></option><?php endforeach; ?></select></div>
        <div style="display:flex;gap:8px;">
          <button type="submit" class="btn btn-navy" style="flex:1;">Lưu</button>
          <?php if ($ed['id']): ?><a class="btn btn-ghost" style="text-decoration:none;" href="CrudForm.php">Hủy</a><?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</section>
<?php render_end(); ?>