<?php
require_once __DIR__ . '/index.php';

$cfg = $_SESSION['quiz_cfg'] ?? ['topic' => 'Lập trình Web', 'count' => 3, 'duration' => 15, 'level' => 'Trung bình'];

if (empty($_SESSION['active_quiz'])) {
    $st = $pdo->prepare('SELECT * FROM questions WHERE topic = ? ORDER BY id ASC LIMIT ' . (int)$cfg['count']);
    $st->execute([$cfg['topic']]);
    $qs = $st->fetchAll() ?: $pdo->query('SELECT * FROM questions ORDER BY id ASC LIMIT ' . (int)$cfg['count'])->fetchAll();
    $_SESSION['active_quiz'] = [
        'topic' => $cfg['topic'],
        'level' => $cfg['level'],
        'deadline' => time() + ((int)$cfg['duration'] * 60),
        'questions' => $qs,
    ];
}

$active = $_SESSION['active_quiz'];
$qs = $active['questions'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sub = $_POST['ans'] ?? [];
    $total = count($qs);
    $correct = 0;
    $details = [];
    foreach ($qs as $q) {
        $qid = (int)$q['id'];
        $picked = in_array($sub[$qid] ?? '', ['A','B','C','D'], true) ? $sub[$qid] : '';
        $ok = ($picked === $q['correct_ans']);
        if ($ok) $correct++;
        $details[] = ['id' => $qid, 'question_text' => $q['question_text'], 'correct_ans' => $q['correct_ans'], 'note' => $q['note'], 'picked' => $picked, 'ok' => $ok];
    }
    $wrong = $total - $correct;
    $pct = $total ? (int)round(($correct / $total) * 100) : 0;
    $userId = current_user()['id'] ?? null;

    $pdo->beginTransaction();
    $insA = $pdo->prepare('INSERT INTO quiz_attempts (user_id, topic, level, total_q, correct_q, wrong_q, score_pct) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $insA->execute([$userId, $active['topic'], $active['level'], $total, $correct, $wrong, $pct]);
    $attemptId = (int)$pdo->lastInsertId();
    $insD = $pdo->prepare('INSERT INTO quiz_attempt_answers (attempt_id, question_id, picked_ans, is_correct) VALUES (?, ?, ?, ?)');
    foreach ($details as $d) $insD->execute([$attemptId, $d['id'], $d['picked'], $d['ok'] ? 1 : 0]);
    $pdo->commit();

    $_SESSION['last_result'] = compact('attemptId', 'total', 'correct', 'wrong', 'pct', 'details');
    unset($_SESSION['active_quiz']);
    header('Location: ResultForm.php');
    exit;
}

$secLeft = max(0, (int)$active['deadline'] - time());
render_top('quiz');
?>
<section class="view active">
  <form class="card" method="post" action="QuizForm.php" id="quizForm">
    <div class="quiz-head">
      <div><strong><?= e($active['topic']) ?></strong> · <span id="clock">15:00</span></div>
      <button type="submit" class="btn btn-navy">Nộp bài</button>
    </div>
    <div class="progress"><div style="width:100%"></div></div>
    <div class="quiz-grid">
      <div>
        <?php foreach ($qs as $i => $q): ?>
          <div style="border:1px solid var(--line);border-radius:10px;padding:16px;margin-bottom:14px;">
            <div style="color:var(--muted);font-size:13px;">Câu <?= $i + 1 ?> / <?= count($qs) ?></div>
            <h3 style="margin:6px 0 12px;"><?= e($q['question_text']) ?></h3>
            <?php foreach (['A'=>'opt_a','B'=>'opt_b','C'=>'opt_c','D'=>'opt_d'] as $k => $col): ?>
              <label class="opt" style="display:flex;align-items:center;gap:10px;">
                <input type="radio" name="ans[<?= (int)$q['id'] ?>]" value="<?= $k ?>" />
                <strong><?= $k ?>.</strong> <span><?= e($q[$col]) ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <aside class="sheet"><strong>Phiếu trả lời</strong><div style="font-size:12.5px;color:var(--muted);margin-top:8px;">Tổng: <?= count($qs) ?> câu</div></aside>
    </div>
  </form>
</section>
<script>
  let sec = <?= $secLeft ?>;
  const clock = document.getElementById('clock');
  const fmt = s => `${String(Math.floor(s/60)).padStart(2,'0')}:${String(s%60).padStart(2,'0')}`;
  clock.textContent = fmt(sec);
  const t = setInterval(() => { sec = Math.max(0, sec - 1); clock.textContent = fmt(sec); if (!sec) { clearInterval(t); document.getElementById('quizForm').submit(); } }, 1000);
</script>
<?php render_end(); ?>