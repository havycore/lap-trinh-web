<?php
require_once __DIR__ . '/index.php';

$cfg = $_SESSION['quiz_cfg'] ?? ['topic' => 'Lập trình Web', 'count' => 3, 'duration' => 15, 'level' => 'Trung bình'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $topic = in_array($_POST['topic'] ?? '', TOPICS, true) ? $_POST['topic'] : TOPICS[0];
    $count = in_array((int)($_POST['count'] ?? 3), [3, 5], true) ? (int)$_POST['count'] : 3;
    $duration = in_array((int)($_POST['duration'] ?? 15), [10, 15], true) ? (int)$_POST['duration'] : 15;
    $level = in_array($_POST['level'] ?? '', ['Dễ', 'Trung bình', 'Khó'], true) ? $_POST['level'] : 'Trung bình';
    $_SESSION['quiz_cfg'] = compact('topic', 'count', 'duration', 'level');
    unset($_SESSION['active_quiz']);
    header('Location: QuizForm.php');
    exit;
}

$counts = [];
foreach ($pdo->query('SELECT topic, COUNT(*) AS cnt FROM questions GROUP BY topic') as $r) {
    $counts[$r['topic']] = (int)$r['cnt'];
}

render_top('topics');
?>
<section class="view active">
  <form class="card" method="post" action="TopicForm.php">
    <h2 style="margin:0 0 4px;">Chọn chủ đề &amp; cấu hình</h2>
    <p style="margin:0;color:var(--muted);font-size:14px;">Chọn chủ đề rồi bấm Bắt đầu làm bài.</p>
    <input type="hidden" name="topic" id="topicInput" value="<?= e($cfg['topic']) ?>" />
    <div class="topics-grid">
      <?php foreach (TOPICS as $t): ?>
        <div class="topic-card <?= $cfg['topic'] === $t ? 'active' : '' ?>" data-t="<?= e($t) ?>">
          <strong><?= e($t) ?></strong>
          <div style="color:var(--muted);font-size:13px;margin-top:6px;"><?= $counts[$t] ?? 0 ?> câu</div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="cfg-grid">
      <div class="field" style="margin:0;"><label>Số câu</label><select name="count"><option value="3" <?= $cfg['count']===3?'selected':'' ?>>3 câu</option><option value="5" <?= $cfg['count']===5?'selected':'' ?>>5 câu</option></select></div>
      <div class="field" style="margin:0;"><label>Thời gian</label><select name="duration"><option value="10" <?= $cfg['duration']===10?'selected':'' ?>>10 phút</option><option value="15" <?= $cfg['duration']===15?'selected':'' ?>>15 phút</option></select></div>
      <div class="field" style="margin:0;"><label>Mức độ</label><select name="level"><?php foreach (['Dễ','Trung bình','Khó'] as $lv): ?><option <?= $cfg['level']===$lv?'selected':'' ?>><?= e($lv) ?></option><?php endforeach; ?></select></div>
    </div>
    <div style="display:flex;justify-content:space-between;margin-top:20px;">
      <a class="btn btn-ghost" style="text-decoration:none;" href="CrudForm.php">Quản lý câu hỏi</a>
      <button type="submit" class="btn btn-navy">Bắt đầu làm bài →</button>
    </div>
  </form>
</section>
<script>
  document.querySelectorAll('.topic-card').forEach(c => c.onclick = () => {
    document.querySelectorAll('.topic-card').forEach(x => x.classList.remove('active'));
    c.classList.add('active');
    document.getElementById('topicInput').value = c.dataset.t;
  });
</script>
<?php render_end(); ?>