-- SEED DATA FOR LIBRARY MANAGEMENT
-- Ngày cập nhật: 30/12/2025 (Khớp với Master Schema)

-- SET FOREIGN_KEY_CHECKS = 0;
-- TRUNCATE TABLE book_transactions;
-- TRUNCATE TABLE books;
-- TRUNCATE TABLE users;
-- TRUNCATE TABLE admins;
-- SET FOREIGN_KEY_CHECKS = 1;

-- 1. DỮ LIỆU ADMIN (Password: 123456)
INSERT INTO admins (login_id, password, actived_flag) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('manager', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- 2. DỮ LIỆU NGƯỜI DÙNG (identity_code thay cho user_code)
INSERT INTO users (id, type, name, identity_code, avatar) VALUES 
(1, 1, 'Nguyễn Văn A', 'SV001', 'avatar1.jpg'),
(2, 1, 'Trần Thị B', 'SV002', 'avatar2.jpg'),
(3, 2, 'Thầy Lê Văn C', 'GV001', 'avatar3.jpg'),
(4, 1, 'Phạm Hồng D', 'SV003', 'avatar4.jpg'),
(5, 2, 'Cô Nguyễn Thị E', 'GV002', 'avatar5.jpg');

-- 3. DỮ LIỆU SÁCH (category thay cho category_code)
INSERT INTO books (id, name, category, author, quantity) VALUES 
(1, 'Kiến trúc máy tính', 'IT', 'Andrew S. Tanenbaum', 5),
(2, 'Cơ sở dữ liệu nâng cao', 'IT', 'Abraham Silberschatz', 3),
(3, 'Toán rời rạc', 'MATH', 'Kenneth H. Rosen', 10),
(4, 'Lập trình PHP thuần', 'IT', 'Bùi Văn Đạt', 7),
(5, 'Quản trị dự án phần mềm', 'MGMT', 'Walker Royce', 2);

-- 4. DỮ LIỆU GIAO DỊCH (Tính toán logic cho ngày 30/12/2025)

-- TH 1: Đã trả (return_actual_date NOT NULL)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES 
(1, 1, '2025-12-01', '2025-12-15', '2025-12-14', 'Trả sách đúng hạn');

-- TH 2: Đang mượn (Chưa tới hạn trả - Plan: 05/01/2026)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES 
(2, 3, '2025-12-25', '2026-01-05', NULL, 'Đang trong thời gian mượn bình thường');

-- TH 3: Quá hạn Cấp độ 1 (Dưới 1 ngày - Plan: 29/12)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES 
(3, 2, '2025-12-15', '2025-12-29', NULL, 'Quá hạn cấp độ 1');

-- TH 4: Quá hạn Cấp độ 2 (Từ 2 - 5 ngày - Plan: 26/12)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES 
(4, 4, '2025-12-10', '2025-12-26', NULL, 'Quá hạn cấp độ 2 (4 ngày)');

-- TH 5: Quá hạn Cấp độ 3 (Từ 6 - 10 ngày - Plan: 22/12)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES 
(5, 5, '2025-12-01', '2025-12-22', NULL, 'Quá hạn cấp độ 3 (8 ngày)');

-- TH 6: Quá hạn Cấp độ 4 (Trên 10 ngày - Plan: 10/12)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES 
(1, 2, '2025-11-20', '2025-12-10', NULL, 'Quá hạn cấp độ 4 (20 ngày)');