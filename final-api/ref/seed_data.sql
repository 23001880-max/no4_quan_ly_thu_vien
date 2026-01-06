
-- SET FOREIGN_KEY_CHECKS = 0;
-- TRUNCATE TABLE book_transactions;
-- TRUNCATE TABLE books;
-- TRUNCATE TABLE users;
-- TRUNCATE TABLE admins;
-- SET FOREIGN_KEY_CHECKS = 1;

-- 1. DỮ LIỆU ADMIN (Password mẫu: '123456' - đã hash giả định hoặc để text tùy code login)
INSERT INTO admins (login_id, password) VALUES 
('admin', '8d969eee56701183c7830cbc509c00c87407d1f6e918f71a951d91ad3bb6e14b'), -- hash của 123456
('manager', '8d969eee56701183c7830cbc509c00c87407d1f6e918f71a951d91ad3bb6e14b');

-- 2. DỮ LIỆU NGƯỜI DÙNG (Type 1: Sinh viên, 2: Giáo viên)
INSERT INTO users (id, type, name, user_code, avatar) VALUES 
(1, 1, 'Nguyễn Văn A', 'SV001', 'avatar1.jpg'),
(2, 1, 'Trần Thị B', 'SV002', 'avatar2.jpg'),
(3, 2, 'Thầy Lê Văn C', 'GV001', 'avatar3.jpg'),
(4, 1, 'Phạm Hồng D', 'SV003', 'avatar4.jpg'),
(5, 2, 'Cô Nguyễn Thị E', 'GV002', 'avatar5.jpg');

-- 3. DỮ LIỆU SÁCH
INSERT INTO books (id, name, category_code, author, quantity) VALUES 
(1, 'Kiến trúc máy tính', 'IT', 'Andrew S. Tanenbaum', 5),
(2, 'Cơ sở dữ liệu nâng cao', 'IT', 'Abraham Silberschatz', 3),
(3, 'Toán rời rạc', 'MATH', 'Kenneth H. Rosen', 10),
(4, 'Lập trình PHP thuần', 'IT', 'Bùi Văn Đạt', 7),
(5, 'Quản trị dự án phần mềm', 'MGMT', 'Walker Royce', 2);

-- 4. DỮ LIỆU GIAO DỊCH (Quan trọng nhất cho chức năng Tìm kiếm nâng cao)

-- TH 1: Đã trả (return_actual_date KHÔNG trống)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES 
(1, 1, '2025-12-01', '2025-12-15', '2025-12-14', 'Trả sách đúng hạn');

-- TH 2: Đang mượn (return_actual_date TRỐNG và ngày hiện tại <= ngày hẹn trả)
-- Ngày hẹn trả là 05/01/2026 (sau hôm nay)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES 
(2, 3, '2025-12-20', '2026-01-05', NULL, 'Đang trong thời gian mượn');

-- TH 3: Quá hạn (return_actual_date TRỐNG và ngày hiện tại > ngày hẹn trả)
-- Ngày hẹn trả là 20/12/2025 (trước hôm nay 9 ngày)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES 
(3, 2, '2025-12-01', '2025-12-20', NULL, 'Quá hạn 9 ngày');

-- TH 4: Quá hạn (Quá hạn 2 ngày)
-- Ngày hẹn trả là 27/12/2025
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES 
(4, 4, '2025-12-10', '2025-12-27', NULL, 'Quá hạn 2 ngày');

-- TH 5: Đã trả (Trả muộn hơn dự kiến)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES 
(5, 5, '2025-11-01', '2025-11-15', '2025-12-01', 'Trả muộn nhưng đã trả xong');