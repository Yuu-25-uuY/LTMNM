-- BT02: Tạo CSDL, bảng students và thêm dữ liệu mẫu
-- Chạy file này trong phpMyAdmin (tab SQL) hoặc terminal MySQL

-- Bước 1: Tạo CSDL
CREATE DATABASE IF NOT EXISTS labdb
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE labdb;

-- Bước 2: Tạo bảng students
CREATE TABLE IF NOT EXISTS students (
    id       INT          AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    email    VARCHAR(100) UNIQUE,
    phone    VARCHAR(20)
);

-- Bước 3: Thêm dữ liệu mẫu
INSERT INTO students (name, email, phone) VALUES
('Nguyen Van A', 'a@example.com', '0123456789'),
('Tran Thi B',   'b@example.com', '0987654321'),
('Le Van C',     'c@example.com', '0369852147'),
('Pham Thi D',   'd@example.com', '0741258963'),
('Hoang Van E',  'e@example.com', '0852963741'),
('Nguyen Thi F', 'f@example.com', '0963147852'),
('Tran Van G',   'g@example.com', '0147258369'),
('Le Thi H',     'h@example.com', '0258369147'),
('Pham Van I',   'i@example.com', '0369147258'),
('Do Thi K',     'k@example.com', '0159357951');
