CREATE DATABASE IF NOT EXISTS login_system;
USE login_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_login DATETIME
);

-- مستخدم افتراضي (كلمة المرور = 123456)
INSERT INTO users (username, email, password)
VALUES ('admin', 'admin@example.com',
        '$2y$10$KIX3Kb9iYjLqfhF5QyA21OE1UixMFS/CsS0P95PSpN7zPaxDB4x3K');
