CREATE DATABASE IF NOT EXISTS b38_final CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE b38_final;

CREATE TABLE IF NOT EXISTS students (
    username VARCHAR(20) PRIMARY KEY,
    password VARCHAR(255) NOT NULL
);

-- 課堂測試帳號，密碼欄存放 password_hash() 的結果。
INSERT IGNORE INTO students (username, password) VALUES
('B38B009', '$2y$12$tJUkbD9N1/hklEdYPYQHLuVZ3qBnj.EgLbdJXU7auDKcVEFaYPy6e');

CREATE TABLE IF NOT EXISTS contact (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(20) NOT NULL,
    name VARCHAR(20) NOT NULL,
    tel VARCHAR(20) NOT NULL,
    FOREIGN KEY (username) REFERENCES students(username)
);

-- 虛構的聯絡人，方便測試分頁。
INSERT IGNORE INTO contact (id, username, name, tel) VALUES
(1, 'B38B009', '小兔', '0000-000001'),
(2, 'B38B009', '小熊', '0000-000002'),
(3, 'B38B009', '小花', '0000-000003'),
(4, 'B38B009', '小明', '0000-000004');
