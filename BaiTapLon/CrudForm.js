function escapeHTML(value) {
    return String(value)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}
class CrudForm {
  constructor(app) {
    this.app = app;
    this.search = "";
    this.topic = "ALL";
    this.editId = null;
    this.el = document.getElementById("view-crud");
  }

  render() {
    const rows = this.app.questions.filter(q => (this.topic === "ALL" || q.topic === this.topic) && q.q.toLowerCase().includes(this.search.toLowerCase()));
    const ed = this.app.questions.find(q => q.id === this.editId) || { topic: "Lập trình Web", q: "", a: "", b: "", c: "", d: "", ans: "A", note: "" };
    this.el.innerHTML = `
      <div class="card">
        <h2 style="margin:0 0 14px;">Quản lý ngân hàng câu hỏi (CRUD)</h2>
        <div class="crud-grid">
          <div>
            <div style="display:flex;gap:8px;margin-bottom:12px;">
              <input id="sQ" value="${escapeHTML(this.search)}" placeholder="Tìm câu hỏi..." style="flex:1;padding:9px 12px;border:1px solid var(--line);border-radius:8px;" />
              <select id="sT" style="width:170px;padding:9px 12px;border:1px solid var(--line);border-radius:8px;">
                <option value="ALL" ${this.topic === "ALL" ? "selected" : ""}>Tất cả chủ đề</option>
                <option ${this.topic === "Lập trình Web" ? "selected" : ""}>Lập trình Web</option>
                <option ${this.topic === "Cơ sở dữ liệu" ? "selected" : ""}>Cơ sở dữ liệu</option>
                <option ${this.topic === "Mạng máy tính" ? "selected" : ""}>Mạng máy tính</option>
                <option ${this.topic === "Cấu trúc dữ liệu" ? "selected" : ""}>Cấu trúc dữ liệu</option>
              </select>
            </div>
            <table>
              <thead><tr><th>ID</th><th>Chủ đề</th><th>Câu hỏi</th><th>Đ/A</th><th></th></tr></thead>
              <tbody>${rows.map(q => `<tr><td>#${q.id}</td><td>${escapeHTML(q.topic)}</td><td>${escapeHTML(q.q)}</td><td><b>${q.ans}</b></td><td><button type="button" class="btn btn-ghost" style="padding:4px 8px;font-size:12px;" data-e="${q.id}">Sửa</button> <button type="button" class="btn btn-danger" style="padding:4px 8px;font-size:12px;" data-d="${q.id}">Xóa</button></td></tr>`).join("")}</tbody>
            </table>
          </div>
          <form id="fCrud" novalidate style="border:1px solid var(--line);border-radius:10px;padding:16px;background:var(--bg);">
            <h3 style="margin:0 0 12px;">${this.editId ? "Sửa #" + this.editId : "Thêm câu hỏi"}</h3>
            <div class="field"><label>Chủ đề</label><select id="cTopic"><option ${ed.topic === "Lập trình Web" ? "selected" : ""}>Lập trình Web</option><option ${ed.topic === "Cơ sở dữ liệu" ? "selected" : ""}>Cơ sở dữ liệu</option><option ${ed.topic === "Mạng máy tính" ? "selected" : ""}>Mạng máy tính</option><option ${ed.topic === "Cấu trúc dữ liệu" ? "selected" : ""}>Cấu trúc dữ liệu</option></select></div>
            <div class="field"><label>Câu hỏi</label><textarea id="cQ" rows="2" required>${escapeHTML(ed.q)}</textarea></div>
            <div class="field"><label>Đáp án A</label><input id="cA" value="${escapeHTML(ed.a)}" required /></div>
            <div class="field"><label>Đáp án B</label><input id="cB" value="${escapeHTML(ed.b)}" required /></div>
            <div class="field"><label>Đáp án C</label><input id="cC" value="${escapeHTML(ed.c)}" required /></div>
            <div class="field"><label>Đáp án D</label><input id="cD" value="${escapeHTML(ed.d)}" required /></div>
            <div class="field"><label>Đáp án đúng</label><select id="cAns">${["A","B","C","D"].map(k => `<option ${ed.ans === k ? "selected" : ""}>${k}</option>`).join("")}</select></div>
            <div style="display:flex;gap:8px;">
              <button class="btn btn-navy" style="flex:1;">Lưu</button>
              ${this.editId ? `<button type="button" class="btn btn-ghost" id="cancelE">Hủy</button>` : ""}
            </div>
          </form>
        </div>
      </div>`;
    this.el.querySelector("#sQ").oninput = (e) => { this.search = e.target.value; this.render(); };
    this.el.querySelector("#sT").onchange = (e) => { this.topic = e.target.value; this.render(); };
    this.el.querySelectorAll("[data-e]").forEach(b => b.onclick = () => { this.editId = Number(b.dataset.e); this.render(); });
    this.el.querySelectorAll("[data-d]").forEach(b => b.onclick = () => {
      const id = Number(b.dataset.d);
      this.app.questions = this.app.questions.filter(q => q.id !== id);
      if (this.editId === id) this.editId = null;
      this.app.saveQuestions(); this.render();
    });
    this.el.querySelector("#cancelE")?.addEventListener("click", () => { this.editId = null; this.render(); });
      
    // Tạo vị trí hiển thị lỗi dưới từng ô nhập
    const cacTruong = ["topic", "q", "a", "b", "c", "d", "ans"];

    cacTruong.forEach(ten => {
      const oNhap = this.el.querySelector(
        ten === "topic" ? "#cTopic" :
        ten === "q" ? "#cQ" :
        ten === "ans" ? "#cAns" :
        "#c" + ten.toUpperCase()
      );

      const loi = document.createElement("div");
      loi.id = "err-" + ten;
      loi.style.color = "red";
      loi.style.fontSize = "13px";
      loi.style.marginBottom = "5px";

      oNhap.insertAdjacentElement("afterend", loi);
    });

    // Xử lý khi bấm nút Lưu
    this.el.querySelector("#fCrud").onsubmit = async (e) => {
      e.preventDefault();

      // Xóa thông báo lỗi cũ
      cacTruong.forEach(ten => {
        const oLoi = this.el.querySelector("#err-" + ten);
        if (oLoi) {
          oLoi.textContent = "";
        }
      });

      // Lấy dữ liệu từ form
      const data = {
        topic: this.el.querySelector("#cTopic").value,
        q: this.el.querySelector("#cQ").value,
        a: this.el.querySelector("#cA").value,
        b: this.el.querySelector("#cB").value,
        c: this.el.querySelector("#cC").value,
        d: this.el.querySelector("#cD").value,
        ans: this.el.querySelector("#cAns").value
      };

      try {
        // Gửi dữ liệu đến PHP để kiểm tra
        const response = await fetch("./validate_question.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify(data)
        });

        if (!response.ok) {
          throw new Error("Lỗi khi gửi dữ liệu đến PHP.");
        }

        const result = await response.json();

        // Nếu dữ liệu không hợp lệ
        if (!result.success) {
          const errors = result.errors || {};

          Object.keys(errors).forEach(ten => {
            const oLoi = this.el.querySelector("#err-" + ten);

            if (oLoi) {
              oLoi.textContent = errors[ten];
            } else if (ten === "form") {
              alert(errors[ten]);
            }
          });

          return;
        }

        // Lấy dữ liệu đã được PHP chuẩn hóa
        const newData = {
          ...result.data,
          note: "Đã lưu từ CRUD."
        };

        // Thêm hoặc sửa câu hỏi
        if (this.editId) {
          this.app.questions = this.app.questions.map(q =>
            q.id === this.editId
              ? { ...q, ...newData }
              : q
          );

          this.editId = null;
        } else {
          const idMoi = this.app.questions.length > 0
            ? Math.max(...this.app.questions.map(q => q.id)) + 1
            : 1;

          this.app.questions.push({
            id: idMoi,
            ...newData
          });
        }

        this.app.saveQuestions();
        this.render();

      } catch (error) {
        alert("Không thể kết nối đến máy chủ PHP!");
        console.error(error);
      }
    };
  }
}
