<?php
require_once __DIR__ . '/index.php';

$filter = in_array($_GET['f'] ?? 'all', ['all','ok','bad'], true) ? ($_GET['f'] ?? 'all') : 'all';
$r = $_SESSION['last_result'] ?? null;
$history = $pdo->query(
    'SELECT a.id, a.topic, a.score_pct, a.correct_q, a.total_q, a.created_at, u.full_name
     FROM quiz_attempts a LEFT JOIN users u ON a.user_id = u.id ORDER BY a.id DESC LIMIT 10'
)->fetchAll();

render_top('result');
?>
<section class="view active">
  <div class="card">
    <?php if (!$r): ?>
      <h3>Chưa có kết quả</h3><p style="color:var(--muted);">Vào <a href="TopicForm.php">Chọn chủ đề</a> để làm bài.</p>
    <?php else: ?>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <h2 style="margin:0;">Kết quả bài làm (#<?= (int)$r['attemptId'] ?>)</h2>
        <a class="btn btn-navy" style="text-decoration:none;" href="TopicForm.php">Làm lại</a>
      </div>
      <div class="kpi-grid">
        <div class="kpi"><small style="color:var(--muted);">Tỷ lệ đúng</small><div style="font-size:28px;font-weight:800;color:var(--ok);"><?= (int)$r['pct'] ?>%</div></div>
        <div class="kpi"><small style="color:var(--muted);">Câu đúng</small><div style="font-size:24px;font-weight:700;"><?= (int)$r['correct'] ?>/<?= (int)$r['total'] ?></div></div>
        <div class="kpi"><small style="color:var(--muted);">Câu sai</small><div style="font-size:24px;font-weight:700;color:var(--bad);"><?= (int)$r['wrong'] ?>/<?= (int)$r['total'] ?></div></div>
      </div>
      <div class="filters">
        <a class="btn btn-ghost <?= $filter==='all'?'active':'' ?>" style="text-decoration:none;" href="ResultForm.php?f=all">Tất cả (<?= (int)$r['total'] ?>)</a>
        <a class="btn btn-ghost <?= $filter==='ok'?'active':'' ?>" style="text-decoration:none;" href="ResultForm.php?f=ok">Đúng (<?= (int)$r['correct'] ?>)</a>
        <a class="btn btn-ghost <?= $filter==='bad'?'active':'' ?>" style="text-decoration:none;" href="ResultForm.php?f=bad">Sai (<?= (int)$r['wrong'] ?>)</a>
      </div>
      <?php foreach ($r['details'] as $i => $d): ?>
        <?php if ($filter==='ok' && !$d['ok']) continue; if ($filter==='bad' && $d['ok']) continue; ?>
        <div class="rev <?= $d['ok']?'ok':'bad' ?>">
          <strong>Câu <?= $i+1 ?> · <?= $d['ok']?'Đúng':'Sai' ?>:</strong> <?= e($d['question_text']) ?>
          <div style="font-size:13px;margin-top:4px;">Bạn chọn: <b><?= e($d['picked'] ?: 'Chưa chọn') ?></b> · Đáp án: <b><?= e($d['correct_ans']) ?></b> · <?= e($d['note']) ?></div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <h3 style="margin:24px 0 10px;">Lịch sử làm bài (MySQL)</h3>
    <table>
      <thead><tr><th>#</th><th>Người làm</th><th>Chủ đề</th><th>Điểm</th><th>Thời gian</th></tr></thead>
      <tbody>
        <?php foreach ($history as $h): ?>
          <tr>
            <td>#<?= (int)$h['id'] ?></td>
            <td><?= e($h['full_name'] ?: 'Khách') ?></td>
            <td><?= e($h['topic']) ?></td>
            <td><b><?= (int)$h['score_pct'] ?>%</b> (<?= (int)$h['correct_q'] ?>/<?= (int)$h['total_q'] ?>)</td>
            <td><?= e($h['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php render_end(); ?>