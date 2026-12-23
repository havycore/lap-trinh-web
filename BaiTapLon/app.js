const SEED_QUESTIONS = [
  { id: 1, topic: "Lập trình Web", q: "Biến siêu toàn cục nào lưu dữ liệu gửi lên bằng POST trong PHP?", a: "$_GET", b: "$_POST", c: "$_FILES", d: "$_COOKIE", ans: "B", note: "$_POST nhận dữ liệu gửi qua body." },
  { id: 2, topic: "Lập trình Web", q: "Hàm nào khởi tạo session trong PHP?", a: "session_start()", b: "init_session()", c: "start_sess()", d: "php_session()", ans: "A", note: "Gọi session_start() trước khi dùng $_SESSION." },
  { id: 3, topic: "Cơ sở dữ liệu", q: "Câu lệnh SQL nào dùng để truy vấn dữ liệu?", a: "INSERT", b: "UPDATE", c: "SELECT", d: "DELETE", ans: "C", note: "SELECT dùng để đọc dữ liệu." },
  { id: 4, topic: "Mạng máy tính", q: "Giao thức tầng Transport có kiểm soát kết nối?", a: "UDP", b: "TCP", c: "IP", d: "ARP", ans: "B", note: "TCP truyền tin cậy, có xác nhận." },
  { id: 5, topic: "Cấu trúc dữ liệu", q: "Cấu trúc nào hoạt động theo LIFO?", a: "Queue", b: "Tree", c: "Stack", d: "Graph", ans: "C", note: "Stack vào sau ra trước (LIFO)." }
];

class App {
  constructor() {
    const checks = [
      ["AuthForm", typeof AuthForm === "function"],
      ["TopicForm", typeof TopicForm === "function"],
      ["QuizForm", typeof QuizForm === "function"],
      ["ResultForm", typeof ResultForm === "function"],
      ["CrudForm", typeof CrudForm === "function"]
    ];
    const missing = checks.filter(([, ok]) => !ok).map(([name]) => name);
    if (missing.length) {
      throw new Error("Thiếu hoặc lỗi cú pháp ở class: " + missing.join(", "));
    }

    this.user = localStorage.getItem("qp_user") || "";
    this.questions = JSON.parse(localStorage.getItem("qp_questions") || "null") || SEED_QUESTIONS;
    this.config = { topic: "Lập trình Web", count: 3, duration: 15, level: "Trung bình" };
    this.result = null;

    this.forms = {
      auth: new AuthForm(this),
      topics: new TopicForm(this),
      quiz: new QuizForm(this),
      result: new ResultForm(this),
      crud: new CrudForm(this)
    };

    document.querySelectorAll("#nav button").forEach(btn => {
      btn.onclick = () => this.go(btn.dataset.view);
    });

    this.updateUserChip();
    Object.values(this.forms).forEach(f => f.render());
  }

  saveQuestions() {
    localStorage.setItem("qp_questions", JSON.stringify(this.questions));
  }

  setUser(name) {
    this.user = name;
    localStorage.setItem("qp_user", name);
    this.updateUserChip();
  }

  updateUserChip() {
    const chip = document.getElementById("userChip");
    if (chip) chip.textContent = this.user ? `Xin chào, ${this.user}` : "Chưa đăng nhập";
  }

  setResult(res) {
    this.result = res;
  }

  go(view) {
    document.querySelectorAll("#nav button").forEach(b => b.classList.toggle("active", b.dataset.view === view));
    document.querySelectorAll(".view").forEach(v => v.classList.toggle("active", v.id === `view-${view}`));
    if (view === "topics") this.forms.topics.render();
    if (view === "result") this.forms.result.render();
    if (view === "crud") this.forms.crud.render();
  }

  startQuiz() {
    this.go("quiz");
    this.forms.quiz.start();
  }
}

window.addEventListener("DOMContentLoaded", () => {
  try {
    new App();
  } catch (err) {
    const wrap = document.querySelector(".wrap");
    if (wrap) {
      wrap.innerHTML = `<div class="card"><h3>Lỗi JS</h3><pre style="white-space:pre-wrap;">${err.stack || err}</pre></div>`;
    }
  }
});