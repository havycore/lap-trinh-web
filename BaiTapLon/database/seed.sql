USE quizz_btl;

-- 1. Dữ liệu mẫu tài khoản sinh viên (@hnmu.edu.vn)
INSERT INTO users (full_name, email, password_hash) VALUES
('Trần Thị Khánh Linh', 'linhtran@hnmu.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Nguyễn Thị Như Quỳnh', 'quynhnguyen@hnmu.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Lê Minh Hoàng', 'hoangle@hnmu.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- 2. Dữ liệu mẫu câu hỏi trắc nghiệm theo 4 chủ đề
INSERT INTO questions (topic, question_text, opt_a, opt_b, opt_c, opt_d, correct_ans, note) VALUES
('Lập trình Web', 'Thẻ HTML nào dùng để tạo liên kết siêu văn bản?', '<link>', '<a>', '<href>', '<url>', 'B', 'Thẻ <a> dùng thuộc tính href để tạo liên kết.'),
('Lập trình Web', 'Biến siêu toàn cục nào trong PHP dùng để nhận dữ liệu từ form method="post"?', '$_GET', '$_POST', '$_SESSION', '$_SERVER', 'B', '$_POST thu thập dữ liệu gửi qua phương thức POST.'),
('Cơ sở dữ liệu', 'Câu lệnh SQL nào dùng để lấy dữ liệu từ bảng?', 'GET', 'OPEN', 'SELECT', 'EXTRACT', 'C', 'SELECT dùng để truy vấn dữ liệu.'),
('Mạng máy tính', 'Giao thức nào hoạt động ở tầng Transport và đảm bảo truyền dữ liệu tin cậy?', 'UDP', 'IP', 'TCP', 'HTTP', 'C', 'TCP thiết lập kết nối và kiểm soát lỗi.'),
('Cấu trúc dữ liệu', 'Cấu trúc dữ liệu ngăn xếp (Stack) hoạt động theo nguyên tắc nào?', 'FIFO', 'LIFO', 'LILO', 'Random', 'B', 'LIFO: Vào sau ra trước (Last In, First Out).');

-- 3. Dữ liệu mẫu lịch sử làm bài
INSERT INTO quiz_attempts (user_id, topic, score_pct, correct_q, total_q)
SELECT id, 'Lập trình Web', 100, 2, 2 FROM users WHERE email = 'linhtran@hnmu.edu.vn'
UNION ALL
SELECT id, 'Cơ sở dữ liệu', 100, 1, 1 FROM users WHERE email = 'quynhnguyen@hnmu.edu.vn';
