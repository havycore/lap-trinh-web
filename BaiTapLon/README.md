# Ứng dụng Luyện tập Trắc nghiệm theo Chủ đề (BaiTapLon)

## 1. Cấu trúc Cơ sở dữ liệu (`quizz_btl`)
Hệ thống sử dụng MySQL/MariaDB (bảng mã `utf8mb4_unicode_ci`) gồm 4 bảng liên kết:
- **`users`**: Lưu trữ thông tin tài khoản sinh viên (`@hnmu.edu.vn`), mật khẩu băm (`password_hash`) và thời gian tạo.
- **`questions`**: Ngân hàng câu hỏi trắc nghiệm theo 4 chủ đề (*Lập trình Web, Cơ sở dữ liệu, Mạng máy tính, Cấu trúc dữ liệu*).
- **`quiz_attempts`**: Lưu lịch sử tổng hợp điểm số các lượt thi của người dùng (`user_id` tham chiếu `users.id`).
- **`attempt_answers`**: Lưu chi tiết đáp án từng câu hỏi trong mỗi lượt thi (nối `quiz_attempts` và `questions`).

## 2. Sơ đồ ERD
![Sơ đồ ERD nhóm](erd-nhom/erd-nhom.png)

## 3. Hướng dẫn cài đặt và chạy script CSDL
1. Khởi động **Apache** và **MySQL** trên XAMPP.
2. Mở **phpMyAdmin** (`http://localhost/phpmyadmin/`).
3. Vào tab **SQL** hoặc **Nhập (Import)**, chạy lần lượt 2 file theo đúng thứ tự:
   - **Bước 1:** Chạy `database/schema.sql` để tạo CSDL `quizz_btl` và cấu trúc các bảng.
   - **Bước 2:** Chạy `database/seed.sql` để nạp dữ liệu mẫu tiếng Việt.
4. Kiểm tra thông số kết nối (`host`, `port`, `user`, `password`) trong file `app.php` cho khớp với máy local và truy cập `http://localhost/lap-trinh-web/BaiTapLon/index.php`.

