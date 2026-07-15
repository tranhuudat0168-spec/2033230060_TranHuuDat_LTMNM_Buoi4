
CREATE DATABASE IF NOT EXISTS labdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE labdb;


CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20)
);


INSERT INTO students (name, email, phone) VALUES
('Nguyen Van A', 'a@example.com', '0123456789'),
('Tran Thi B', 'b@example.com', '0987654321'),
('Tran Thi I', 'i@example.com', '0987654321'),
('Tran Thi J', 'j@example.com', '0987654321'),
('Tran Thi K', 'k@example.com', '0987654321'),
('Tran Thi L', 'l@example.com', '0987654321'),
('Tran Thi M', 'm@example.com', '0987654321');


ALTER TABLE students ADD COLUMN birthday DATE NULL;
UPDATE students SET birthday = '2004-05-12' WHERE id = 1;
UPDATE students SET birthday = '2003-11-23' WHERE id = 2;