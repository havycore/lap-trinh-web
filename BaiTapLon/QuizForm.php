<?php

class QuizForm
{
    private $questions;
    private $config;
    private $sessionKey = 'quiz_form';

    public function __construct(array $questions, array $config)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->questions = $questions;
        $this->config = $config;

        if (!isset($_SESSION[$this->sessionKey])) {
            $_SESSION[$this->sessionKey] = [
                'started'    => false,
                'quizSet'    => [],
                'idx'        => 0,
                'answers'    => [],
                'endTime'    => 0,
                'submitting' => false,
                'result'     => null,
            ];
        }
    }

    public function isStarted(): bool
    {
        return !empty($_SESSION[$this->sessionKey]['started']);
    }

    public function getResult(): ?array
    {
        return $_SESSION[$this->sessionKey]['result'] ?? null;
    }

    // Bắt đầu bài thi (thay thế start())
    public function start(): void
    {
        $topic = $this->config['topic'] ?? '';
        $count = (int)($this->config['count'] ?? 10);
        $duration = (int)($this->config['duration'] ?? 15);

        $pool = array_values(array_filter(
            $this->questions,
            function ($q) use ($topic) {
                return ($q['topic'] ?? '') === $topic;
            }
        ));

        $quizSet = array_slice($pool, 0, min($count, count($pool)));

        $_SESSION[$this->sessionKey] = [
            'started'    => true,
            'quizSet'    => $quizSet,
            'idx'        => 0,
            'answers'    => [],
            'endTime'    => empty($quizSet) ? 0 : (time() + $duration * 60),
            'submitting' => false,
            'result'     => null,
        ];
    }

    // Số giây còn lại (thay thế startTimer() phía server)
    public function getRemainingSeconds(): int
    {
        $endTime = $_SESSION[$this->sessionKey]['endTime'] ?? 0;
        return max(0, $endTime - time());
    }

    // Định dạng thời gian MM:SS (thay thế fmt(s))
    public function fmt(int $s): string
    {
        $n = max(0, $s);
        return sprintf('%02d:%02d', intdiv($n, 60), $n % 60);
    }

    // Xử lý toàn bộ sự kiện POST từ form (thay thế các onclick trong JS)
    public function handleRequest(): void
    {
        $state = &$_SESSION[$this->sessionKey];

        // Tự động nộp bài nếu hết giờ (kể cả khi user chỉ tải lại trang)
        if (
            $state['started'] &&
            !empty($state['quizSet']) &&
            $state['result'] === null &&
            $this->getRemainingSeconds() <= 0
        ) {
            $this->submit();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $this->redirectSelf();
            }
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        // Bắt đầu lại bài thi
        if (isset($_POST['action']) && $_POST['action'] === 'start') {
            $this->start();
            $this->redirectSelf();
            return;
        }

        if (empty($state['quizSet']) || $state['submitting'] || $state['result'] !== null) {
            return;
        }

        // Chọn đáp án
        if (isset($_POST['pick'])) {
            $pick = strtoupper((string)$_POST['pick']);
            $currentQ = $state['quizSet'][$state['idx']] ?? null;

            if ($currentQ && in_array($pick, ['A', 'B', 'C', 'D'], true)) {
                $state['answers'][$currentQ['id']] = $pick;
            }
        }
        // Chọn câu hỏi trong phiếu trả lời
        elseif (isset($_POST['goto']) && is_numeric($_POST['goto'])) {
            $target = (int)$_POST['goto'];
            if ($target >= 0 && $target < count($state['quizSet'])) {
                $state['idx'] = $target;
            }
        }
        // Câu trước / Câu tiếp / Nộp bài
        elseif (isset($_POST['action'])) {
            $action = (string)$_POST['action'];

            if ($action === 'prev' && $state['idx'] > 0) {
                $state['idx']--;
            } elseif ($action === 'next') {
                if ($state['idx'] < count($state['quizSet']) - 1) {
                    $state['idx']++;
                } else {
                    $this->submit();
                }
            } elseif ($action === 'submit') {
                $this->submit();
            }
        }

        $this->redirectSelf();
    }

    // Chấm bài và lưu kết quả (thay thế syncQuestions() + submit())
    public function submit(): void
    {
        $state = &$_SESSION[$this->sessionKey];

        if ($state['submitting'] || empty($state['quizSet']) || $state['result'] !== null) {
            return;
        }

        $state['submitting'] = true;

        $total = count($state['quizSet']);
        $correct = 0;
        $details = [];

        foreach ($state['quizSet'] as $q) {
            $id = $q['id'];
            $pick = $state['answers'][$id] ?? '';

            // Đổi khóa 'answer' nếu dữ liệu của bạn dùng tên khác (ví dụ 'correct' hoặc 'ans')
            $correctAnswer = strtoupper((string)($q['answer'] ?? $q['correct'] ?? $q['ans'] ?? ''));
            $isOk = ($pick !== '' && $pick === $correctAnswer);

            if ($isOk) {
                $correct++;
            }

            $details[] = array_merge($q, [
                'pick' => $pick,
                'ok'   => $isOk,
            ]);
        }

        $wrong = $total - $correct;
        $pct = $total > 0 ? (int)round(($correct / $total) * 100) : 0;

        $state['result'] = [
            'total'   => $total,
            'correct' => $correct,
            'wrong'   => $wrong,
            'pct'     => $pct,
            'details' => $details,
        ];

        $state['submitting'] = false;
    }

    // Hiển thị giao diện bài thi / kết quả (thay thế render())
    public function render(): void
    {
        $state = $_SESSION[$this->sessionKey];

        // Nếu đã nộp bài -> hiện trang kết quả
        if ($state['result'] !== null) {
            $this->renderResult($state['result']);
            return;
        }

        // Chưa bắt đầu bài thi
        if (!$state['started']) {
            ?>
            <div class="card">
                <p>Chưa có bài thi nào được bắt đầu.</p>
                <form method="post">
                    <button type="submit" class="btn btn-navy" name="action" value="start">
                        Bắt đầu làm bài
                    </button>
                </form>
            </div>
            <?php
            return;
        }

        $quizSet = $state['quizSet'];

        // Chủ đề không có câu hỏi nào
        if (empty($quizSet)) {
            ?>
            <div class="card">
                <h3>Chưa có câu hỏi</h3>
                <p>Chủ đề này hiện chưa có câu hỏi nào.</p>
            </div>
            <?php
            return;
        }

        $idx = $state['idx'];
        if ($idx < 0 || $idx >= count($quizSet)) {
            echo '<div class="card"><p>Chưa có bài thi nào được bắt đầu.</p></div>';
            return;
        }

        $q = $quizSet[$idx];
        $picked = $state['answers'][$q['id']] ?? '';
        $total = count($quizSet);
        $pct = (int)round((($idx + 1) / $total) * 100);
        $secLeft = $this->getRemainingSeconds();
        ?>
        <form method="post" id="quizForm">
            <div class="card">
                <div class="quiz-head">
                    <div>
                        <strong><?= $this->e($this->config['topic'] ?? '') ?></strong>
                        · <span id="clock" data-sec="<?= $secLeft ?>"><?= $this->fmt($secLeft) ?></span>
                    </div>

                    <button type="submit" class="btn btn-navy" id="submitQuiz" name="action" value="submit">
                        Nộp bài
                    </button>
                </div>

                <div class="progress">
                    <div style="width:<?= $pct ?>%"></div>
                </div>

                <div class="quiz-grid">
                    <div>
                        <div style="color:var(--muted);font-size:13px;margin-bottom:6px;">
                            Câu <?= $idx + 1 ?> / <?= $total ?>
                        </div>

                        <h3 style="margin:0 0 16px;"><?= $this->e($q['q'] ?? '') ?></h3>

                        <?php foreach (['A', 'B', 'C', 'D'] as $k): ?>
                            <button
                                type="submit"
                                name="pick"
                                value="<?= $k ?>"
                                class="opt <?= $picked === $k ? 'active' : '' ?>"
                            >
                                <strong><?= $k ?>.</strong>
                                <span><?= $this->e($q[strtolower($k)] ?? '') ?></span>
                            </button>
                        <?php endforeach; ?>

                        <div style="display:flex;justify-content:space-between;margin-top:18px;">
                            <button
                                type="submit"
                                class="btn btn-ghost"
                                id="prevQ"
                                name="action"
                                value="prev"
                                <?= $idx === 0 ? 'disabled' : '' ?>
                            >
                                ← Câu trước
                            </button>

                            <button
                                type="submit"
                                class="btn btn-navy"
                                id="nextQ"
                                name="action"
                                value="next"
                            >
                                <?= $idx === $total - 1 ? 'Hoàn tất' : 'Câu tiếp →' ?>
                            </button>
                        </div>
                    </div>

                    <aside class="sheet">
                        <strong>Phiếu trả lời</strong>

                        <div class="sheet-grid">
                            <?php foreach ($quizSet as $i => $it): ?>
                                <?php
                                $btnClass = '';
                                if ($i === $idx) {
                                    $btnClass = 'now';
                                } elseif (!empty($state['answers'][$it['id']])) {
                                    $btnClass = 'done';
                                }
                                ?>
                                <button type="submit" name="goto" value="<?= $i ?>" class="<?= $btnClass ?>">
                                    <?= $i + 1 ?>
                                </button>
                            <?php endforeach; ?>
                        </div>

                        <div style="font-size:12.5px;color:var(--muted);">
                            Đã làm: <?= count($state['answers']) ?>/<?= $total ?>
                        </div>
                    </aside>
                </div>
            </div>
        </form>
        <?php
    }

    // Giao diện kết quả mặc định (có thể thay bằng giao diện riêng của bạn)
    private function renderResult(array $result): void
    {
        ?>
        <div class="card">
            <h3>Kết quả bài thi</h3>
            <p>
                Đúng: <strong><?= $result['correct'] ?>/<?= $result['total'] ?></strong>
                | Sai/Chưa làm: <strong><?= $result['wrong'] ?></strong>
                | Điểm: <strong><?= $result['pct'] ?>%</strong>
            </p>

            <div style="margin: 16px 0;">
                <?php foreach ($result['details'] as $i => $item): ?>
                    <?php $correctKey = strtoupper((string)($item['answer'] ?? $item['correct'] ?? $item['ans'] ?? '')); ?>
                    <div style="padding:10px;border:1px solid #ddd;border-radius:6px;margin-bottom:8px;">
                        <div>
                            <strong>Câu <?= $i + 1 ?>:</strong>
                            <?= $this->e($item['q'] ?? '') ?>
                        </div>
                        <div style="font-size:13px;margin-top:4px;">
                            Bạn chọn: <strong><?= $item['pick'] !== '' ? $this->e($item['pick']) : 'Chưa chọn' ?></strong>
                            | Đáp án đúng: <strong><?= $this->e($correctKey) ?></strong>
                            | <?= $item['ok'] ? '✅ Đúng' : '❌ Sai' ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <form method="post">
                <button type="submit" class="btn btn-navy" name="action" value="start">
                    Làm lại bài thi
                </button>
            </form>
        </div>
        <?php
    }

    private function redirectSelf(): void
    {
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }

    private function e($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
// --- PHẦN KHỞI TẠO & CHẠY GIAO DIỆN LÀM BÀI ---
require_once __DIR__ . '/index.php';

$cfg = $_SESSION['quiz_cfg'] ?? ['topic' => TOPICS[0], 'count' => 3, 'duration' => 15, 'level' => 'Trung bình'];

// Lấy câu hỏi từ CSDL và đổi tên cột cho khớp với QuizForm
$stmt = $pdo->prepare('SELECT id, topic, question_text AS q, opt_a AS a, opt_b AS b, opt_c AS c, opt_d AS d, correct_ans AS answer, note FROM questions WHERE topic = ?');
$stmt->execute([$cfg['topic']]);
$questions = $stmt->fetchAll();

// Nếu bấm "Bắt đầu làm bài" từ TopicForm sang thì reset phiên làm bài cũ
if (!isset($_SESSION['active_quiz'])) {
    unset($_SESSION['quiz_form']);
    $_SESSION['active_quiz'] = true;
}

$quiz = new QuizForm($questions, $cfg);

// Tự động bắt đầu bài thi khi mới vào từ trang chọn chủ đề
if (!$quiz->isStarted() && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $quiz->start();
}

$quiz->handleRequest();

// Nếu vừa nộp bài xong -> lưu kết quả vào MySQL và chuyển sang trang ResultForm.php
$res = $quiz->getResult();
if ($res !== null) {
    $u = current_user();
    $userId = $u ? (int)$u['id'] : null;

    $ins = $pdo->prepare('INSERT INTO quiz_attempts (user_id, topic, score_pct, correct_q, total_q) VALUES (?, ?, ?, ?, ?)');
    $ins->execute([$userId, $cfg['topic'], $res['pct'], $res['correct'], $res['total']]);
    $attemptId = (int)$pdo->lastInsertId();

    $formattedDetails = [];
    foreach ($res['details'] as $d) {
        $formattedDetails[] = [
            'ok'            => $d['ok'],
            'question_text' => $d['q'] ?? '',
            'picked'        => $d['pick'] ?? '',
            'correct_ans'   => $d['answer'] ?? '',
            'note'          => $d['note'] ?? ''
        ];
    }

    $_SESSION['last_result'] = [
        'attemptId' => $attemptId,
        'pct'       => $res['pct'],
        'correct'   => $res['correct'],
        'wrong'     => $res['wrong'],
        'total'     => $res['total'],
        'details'   => $formattedDetails
    ];

    unset($_SESSION['quiz_form'], $_SESSION['active_quiz']);
    header('Location: ResultForm.php');
    exit;
}

render_top('quiz');
echo '<section class="view active">';
$quiz->render();
echo '</section>';
?>
<script>
// Đếm ngược đồng hồ thời gian làm bài trên giao diện
const clk = document.getElementById('clock');
if (clk) {
    let sec = parseInt(clk.dataset.sec || '0', 10);
    const timer = setInterval(() => {
        if (sec <= 0) {
            clearInterval(timer);
            document.getElementById('quizForm')?.submit();
            return;
        }
        sec--;
        const m = String(Math.floor(sec / 60)).padStart(2, '0');
        const s = String(sec % 60).padStart(2, '0');
        clk.textContent = `${m}:${s}`;
    }, 1000);
}
</script>
<?php render_end(); ?>
