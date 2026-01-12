-- database.sql
-- Database: library_db

SET FOREIGN_KEY_CHECKS = 0;

-- 1. Bảng quản trị
DROP TABLE IF EXISTS admins;
CREATE TABLE admins (
    id INT(10) AUTO_INCREMENT PRIMARY KEY,
    login_id CHAR(15) UNIQUE NOT NULL,
    password VARCHAR(64) NOT NULL,
    actived_flag TINYINT(1) DEFAULT 1 COMMENT '0: not active, 1: actived',
    reset_password_token VARCHAR(100) DEFAULT NULL,
    updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Bảng người dùng
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT(10) AUTO_INCREMENT PRIMARY KEY,
    type TINYINT(1) DEFAULT 1 COMMENT '1: student, 2: teacher',
    name VARCHAR(250) NOT NULL,
    identity_code CHAR(15) UNIQUE NOT NULL,
    avatar VARCHAR(250) DEFAULT NULL,
    description TEXT,
    updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ràng buộc: admins.login_id phải có trong users.identity_code
ALTER TABLE admins
    ADD CONSTRAINT fk_admin_user
    FOREIGN KEY (login_id) REFERENCES users(identity_code)
    ON DELETE RESTRICT ON UPDATE CASCADE;

-- 3. Bảng sách
DROP TABLE IF EXISTS books;
CREATE TABLE books (
    id INT(10) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(250) NOT NULL,
    category CHAR(10) COMMENT 'code of category',
    author VARCHAR(250),
    quantity INT(3) DEFAULT 0,
    avatar VARCHAR(250) DEFAULT NULL,
    description TEXT,
    updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

<<<<<<< HEAD
-- 4. Bảng giao dịch
=======
-- 4. Bảng giao dịch mượn sách
>>>>>>> c0a710ab124fd778700e5725cc25e5a37b034275
DROP TABLE IF EXISTS book_transactions;
CREATE TABLE book_transactions (
    id INT(10) AUTO_INCREMENT PRIMARY KEY,
    book_id INT(10) NOT NULL,
    user_id INT(10) NOT NULL,
    borrowed_date DATE NOT NULL,
    return_plan_date DATE NOT NULL,
    return_actual_date DATE DEFAULT NULL,
    description TEXT,
    updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
<<<<<<< HEAD
    INDEX idx_borrow_date (borrowed_date),
    INDEX idx_plan_date (return_plan_date),
=======
    
    INDEX idx_borrow_date (borrowed_date),
    INDEX idx_plan_date (return_plan_date),
    
>>>>>>> c0a710ab124fd778700e5725cc25e5a37b034275
    CONSTRAINT fk_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    CONSTRAINT fk_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;
