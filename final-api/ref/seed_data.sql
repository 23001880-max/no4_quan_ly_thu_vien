-- SEED DATA FOR LIBRARY MANAGEMENT
-- Ngay cap nhat: 30/12/2025 (khop voi Master Schema)

-- SET FOREIGN_KEY_CHECKS = 0;
-- TRUNCATE TABLE book_transactions;
-- TRUNCATE TABLE books;
-- TRUNCATE TABLE users;
-- TRUNCATE TABLE admins;
-- SET FOREIGN_KEY_CHECKS = 1;

-- 1. DU LIEU NGUOI DUNG (identity_code)
INSERT INTO users (id, type, name, identity_code, avatar) VALUES
(1, 1, 'Nguyen Van A', 'SV001', 'avatar1.jpg'),
(2, 1, 'Tran Thi B', 'SV002', 'avatar2.jpg'),
(3, 2, 'Thay Le Van C', 'GV001', 'avatar3.jpg'),
(4, 1, 'Pham Hong D', 'SV003', 'avatar4.jpg'),
(5, 2, 'Co Nguyen Thi E', 'GV002', 'avatar5.jpg'),
(6, 2, 'Admin Account', 'admin', NULL),
(7, 2, 'Manager Account', 'manager', NULL);

-- 2. DU LIEU ADMIN (Password: 123456)
INSERT INTO admins (login_id, password, actived_flag) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('manager', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('SV001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('SV002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- 3. DU LIEU SACH
INSERT INTO books (id, name, category, author, quantity) VALUES
(1, 'Kien truc may tinh', 'KHTN', 'Andrew S. Tanenbaum', 5),
(2, 'Co so du lieu nang cao', 'KHTN', 'Abraham Silberschatz', 3),
(3, 'Toan roi rac', 'KHTN', 'Kenneth H. Rosen', 10),
(4, 'Lap trinh PHP thuan', 'KHTN', 'Bui Van Dat', 7),
(5, 'Quan tri du an phan mem', 'KHTN', 'Walker Royce', 2),
(6, 'Doraemon tap 1', 'MANGA', 'Fujiko Fujio', 8),
(7, 'One Piece tap 100', 'MANGA', 'Eiichiro Oda', 4),
(8, 'Truyen Kieu', 'VH', 'Nguyen Du', 6),
(9, 'Tat den', 'VH', 'Ngo Tat To', 3),
(10, 'Toan lop 12', 'SGK', 'Bo Giao duc', 15),
(11, 'Ly lop 11', 'SGK', 'Bo Giao duc', 12),
(12, 'Hoa hoc dai cuong', 'SGK', 'NXB Giao duc', 9);

-- 4. DU LIEU GIAO DICH
-- TH 1: Da tra (return_actual_date NOT NULL)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES
(1, 1, '2025-12-01', '2025-12-15', '2025-12-14', 'Tra sach dung han');

-- TH 2: Dang muon (chua toi han tra - Plan: 05/01/2026)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES
(2, 3, '2025-12-25', '2026-01-05', NULL, 'Dang muon binh thuong');

-- TH 3: Qua han cap 1 (duoi 1 ngay - Plan: 29/12)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES
(3, 2, '2025-12-15', '2025-12-29', NULL, 'Qua han cap 1');

-- TH 4: Qua han cap 2 (2-5 ngay - Plan: 26/12)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES
(4, 4, '2025-12-10', '2025-12-26', NULL, 'Qua han cap 2 (4 ngay)');

-- TH 5: Qua han cap 3 (6-10 ngay - Plan: 22/12)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES
(5, 5, '2025-12-01', '2025-12-22', NULL, 'Qua han cap 3 (8 ngay)');

-- TH 6: Qua han cap 4 (tren 10 ngay - Plan: 10/12)
INSERT INTO book_transactions (book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description) VALUES
(1, 2, '2025-11-20', '2025-12-10', NULL, 'Qua han cap 4 (20 ngay)');

INSERT INTO book_transactions
(book_id, user_id, borrowed_date, return_plan_date, return_actual_date, description)
VALUES
(6, 1, '2025-12-10', '2025-12-20', '2025-12-21', 'Tra sach tre 1 ngay');
