-- Create database
CREATE DATABASE IF NOT EXISTS cakephp_crud;

-- Use the database
USE cakephp_crud;

-- Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(15),
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    address TEXT,
    role ENUM('Admin','User') NOT NULL DEFAULT 'User',
    status BOOLEAN DEFAULT 1,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create sessions table
CREATE TABLE sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    session_id VARCHAR(255),
    ip_address VARCHAR(50),
    browser VARCHAR(100),
    os VARCHAR(100),
    device VARCHAR(50),
    login_time DATETIME,
    logout_time DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert default admin user
INSERT INTO users (name, phone, email, password, address, role, status) 
VALUES (
    'Administrator',
    '1234567890',
    'admin@example.com',
    '$2y$10$ntk/oD9I5PWaS.C0u0Nny.6nYqQAD2IrN5YOJhotICyoS7OzPSkpi', -- password: admin123
    'Admin Office',
    'Admin',
    1
);

-- Alternative: Gmail admin user (uncomment if you prefer Gmail)
-- INSERT INTO users (name, phone, email, password, address, role, status) 
-- VALUES (
--     'Administrator',
--     '1234567890',
--     'admin@gmail.com',
--     '$2y$10$ntk/oD9I5PWaS.C0u0Nny.6nYqQAD2IrN5YOJhotICyoS7OzPSkpi', -- password: admin123
--     'Admin Office',
--     'Admin',
--     1
-- );