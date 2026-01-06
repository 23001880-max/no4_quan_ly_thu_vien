-- database.sql

-- SET FOREIGN_KEY_CHECKS = 0; -- Tắt kiểm tra khóa ngoại để xóa bảng cho dễ

-- 1. Bảng quản trị
DROP TABLE IF EXISTS admins;
CREATE TABLE admins (
    id INT(10) AUTO_INCREMENT PRIMARY KEY,
    login_id VARCHAR(20) UNIQUE NOT NULL,
    password VARCHAR(64) NOT NULL,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Bảng người dùng (Sinh viên/Giáo viên)
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT(10) AUTO_INCREMENT PRIMARY KEY,
    type TINYINT(1) COMMENT '1: student, 2: teacher',
    name VARCHAR(250) NOT NULL,
    user_code CHAR(15) UNIQUE NOT NULL, -- Mã SV hoặc mã GV
    avatar VARCHAR(250),
    description TEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Bảng sách
DROP TABLE IF EXISTS books;
CREATE TABLE books (
    id INT(10) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(250) NOT NULL,
    category_code CHAR(10),
    author VARCHAR(250),
    quantity INT(3) DEFAULT 0,
    avatar VARCHAR(250),
    description TEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Bảng giao dịch (Trọng tâm của nhóm nghiệp vụ 9-14)
DROP TABLE IF EXISTS book_transactions;
CREATE TABLE book_transactions (
    id INT(10) AUTO_INCREMENT PRIMARY KEY,
    book_id INT(10) NOT NULL,
    user_id INT(10) NOT NULL,
    borrowed_date DATE NOT NULL,
    return_plan_date DATE NOT NULL,
    return_actual_date DATE DEFAULT NULL,
    description TEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- SET FOREIGN_KEY_CHECKS = 1; -- Bật lại kiểm tra khóa ngoại