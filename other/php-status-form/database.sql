-- database.sql
-- نفّذ هذا الكود في تبويب "SQL" داخل phpMyAdmin على InfinityFree
-- بعد اختيار قاعدة البيانات الخاصة بك

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    status TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
