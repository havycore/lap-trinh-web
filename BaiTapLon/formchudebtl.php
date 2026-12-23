<?php
// session-03/formchude.php
$topics = [
    ["name" => "Lập trình Web", "count" => 2],
    ["name" => "Cơ sở dữ liệu", "count" => 1],
    ["name" => "Mạng máy tính", "count" => 1],
    ["name" => "Cấu trúc dữ liệu", "count" => 1],
];
$selectedTopic = "Mạng máy tính";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>QUIZZ TRẮC NGHIỆM THEO CHỦ ĐỀ</title>
  <style>
    :root {
      --navy: #0a2d52;
      --navy-2: #123c69;
      --bg: #f4f7fb;
      --card: #ffffff;
      --panel: #f1f4f8;
      --text: #0f172a;
      --muted: #64748b;
      --border: #cbd5e1;
      --border-soft: #e2e8f0;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
      background: var(--bg);
      color: var(--text);
    }

    .topbar {
      background: var(--navy);
      color: #fff;
      padding: 12px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 700;
      font-size: 15px;
      letter-spacing: 0.3px;
    }

    .brand-badge {
      width: 24px;
      height: 24px;
      border-radius: 5px;
      background: #fff;
      color: var(--navy);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 13px;
    }

    .nav-group {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }

    .nav-btn {
      background: transparent;
      color: #e2e8f0;
      border: 1px solid rgba(255, 255, 255, 0.25);
      border-radius: 6px;
      padding: 6px 12px;
      font-size: 13px;
      cursor: pointer;
    }

    .nav-btn:hover { background: rgba(255, 255, 255, 0.12); }

    .nav-btn.active {
      background: #fff;
      color: var(--navy);
      border-color: #fff;
      font-weight: 600;
    }

    .user-pill {
      background: var(--navy-2);
      color: #f8fafc;
      border-radius: 999px;
      padding: 6px 14px;
      font-size: 13px;
      white-space: nowrap;
    }

    .page-wrap {
      max-width: 1080px;
      margin: 36px auto;
      padding: 0 20px;
    }

    .main-card {
      background: var(--card);
      border: 1px solid var(--border-soft);
      border-radius: 14px;
      padding: 32px 36px;
      box-shadow: 0 8px 28px rgba(15, 23, 42, 0.04);
    }

    h2 {
      margin: 0 0 6px;
      font-size: 24px;
      font-weight: 700;
    }

    .subtitle {
      margin: 0 0 24px;
      color: var(--muted);
      font-size: 14px;
    }

    .topics-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 14px;
      margin-bottom: 22px;
    }

    .topic-card {
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 16px 18px;
      cursor: pointer;
      text-align: left;
      transition: border-color 0.15s ease, background 0.15s ease;
    }

    .topic-card:hover { border-color: var(--navy); }

    .topic-card.active {
      border: 1.5px solid var(--navy);
      background: #eef3f9;
    }

    .topic-title {
      font-size: 15px;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 6px;
    }

    .topic-count {
      font-size: 13px;
      color: var(--muted);
    }

    .cfg-box {
      background: var(--panel);
      border: 1px solid var(--border-soft);
      border-radius: 10px;
      padding: 18px 20px;
      margin-bottom: 24px;
    }

    .cfg-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 18px;
    }

    .field label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: #334155;
      margin-bottom: 8px;
    }

    .field select {
      width: 100%;
      height: 42px;
      padding: 0 12px;
      border-radius: 8px;
      border: 1px solid var(--border);
      background: #fff;
      font-size: 14px;
      color: var(--text);
    }

    .actions {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .btn {
      height: 40px;
      padding: 0 18px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      border: 1px solid transparent;
    }

    .btn-ghost {
      background: #fff;
      color: var(--text);
      border-color: var(--border);
    }

    .btn-ghost:hover { background: #f8fafc; }

    .btn-navy {
      background: var(--navy);
      color: #fff;
    }

    .btn-navy:hover { background: var(--navy-2); }

    @media (max-width: 900px) {
      .topics-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 640px) {
      .main-card { padding: 20px; }
      .topics-grid, .cfg-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="brand">
      <span class="brand-badge">Q</span>
      <span>QUIZZ TRẮC NGHIỆM THEO CHỦ ĐỀ</span>
    </div>

    <nav class="nav-group">
      <button type="button" class="nav-btn" data-nav="login">Đăng nhập</button>
      <button type="button" class="nav-btn active" data-nav="topics">Chọn chủ đề</button>
      <button type="button" class="nav-btn" data-nav="quiz">Làm bài</button>
      <button type="button" class="nav-btn" data-nav="results">Kết quả</button>
      <button type="button" class="nav-btn" data-nav="crud">Quản lý CRUD</button>
    </nav>

    <div class="user-pill">Xin chào, nhung@hnmu.edu.vn</div>
  </header>

  <main class="page-wrap">
    <div id="view-topics">
      <div class="main-card">
        <h2>Chọn chủ đề &amp; cấu hình</h2>
        <p class="subtitle">Chọn chủ đề rồi bấm Bắt đầu làm bài.</p>

        <div class="topics-grid">
          <?php foreach ($topics as $t): ?>
            <button
              type="button"
              class="topic-card <?= $t['name'] === $selectedTopic ? 'active' : '' ?>"
              data-t="<?= htmlspecialchars($t['name']) ?>"
            >
              <div class="topic-title"><?= htmlspecialchars($t['name']) ?></div>
              <div class="topic-count"><?= $t['count'] ?> câu</div>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="cfg-box">
          <div class="cfg-grid">
            <div class="field">
              <label for="cCount">Số câu</label>
              <select id="cCount">
                <option value="3" selected>3 câu</option>
                <option value="5">5 câu</option>
                <option value="10">10 câu</option>
              </select>
            </div>

            <div class="field">
              <label for="cDur">Thời gian</label>
              <select id="cDur">
                <option value="5">5 phút</option>
                <option value="10">10 phút</option>
                <option value="15" selected>15 phút</option>
              </select>
            </div>

            <div class="field">
              <label for="cLvl">Mức độ</label>
              <select id="cLvl">
                <option value="Dễ">Dễ</option>
                <option value="Trung bình" selected>Trung bình</option>
                <option value="Khó">Khó</option>
              </select>
            </div>
          </div>
        </div>

        <div class="actions">
          <button type="button" class="btn btn-ghost" id="toCrud">Quản lý câu hỏi</button>
          <button type="button" class="btn btn-navy" id="startBtn">Bắt đầu làm bài &rarr;</button>
        </div>
      </div>
    </div>
  </main>

  <script>
    class TopicForm {
      constructor(app) {
        this.app = app;
        this.el = document.getElementById("view-topics");
        this.bindEvents();
      }

      bindEvents() {
        if (!this.el) return;
        const cfg = this.app.config;

        this.el.querySelectorAll(".topic-card").forEach((card) => {
          card.addEventListener("click", () => {
            this.el.querySelectorAll(".topic-card").forEach((c) => c.classList.remove("active"));
            card.classList.add("active");
            cfg.topic = card.dataset.t;
          });
        });

        const cCount = this.el.querySelector("#cCount");
        const cDur = this.el.querySelector("#cDur");
        const cLvl = this.el.querySelector("#cLvl");
        const toCrud = this.el.querySelector("#toCrud");
        const startBtn = this.el.querySelector("#startBtn");

        if (cCount) cCount.addEventListener("change", (e) => { cfg.count = Number(e.target.value); });
        if (cDur) cDur.addEventListener("change", (e) => { cfg.duration = Number(e.target.value); });
        if (cLvl) cLvl.addEventListener("change", (e) => { cfg.level = e.target.value; });

        if (toCrud) toCrud.addEventListener("click", () => this.app.go("crud"));
        if (startBtn) {
          startBtn.addEventListener("click", () => {
            cfg.count = Number(cCount.value);
            cfg.duration = Number(cDur.value);
            cfg.level = cLvl.value;
            this.app.startQuiz();
          });
        }
      }
    }

    const demoApp = window.app || {
      config: { topic: "Mạng máy tính", count: 3, duration: 15, level: "Trung bình" },
      go(view) { alert("Chuyển sang màn hình: " + view); },
      startQuiz() {
        alert(
          "Bắt đầu làm bài:\n" +
          "Chủ đề: " + this.config.topic + "\n" +
          "Số câu: " + this.config.count + "\n" +
          "Thời gian: " + this.config.duration + " phút\n" +
          "Mức độ: " + this.config.level
        );
      }
    };

    document.querySelectorAll(".nav-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        const target = btn.dataset.nav;
        document.querySelectorAll(".nav-btn").forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        if (target !== "topics") demoApp.go(target);
      });
    });

    new TopicForm(demoApp);
  </script>
</body>
</html>