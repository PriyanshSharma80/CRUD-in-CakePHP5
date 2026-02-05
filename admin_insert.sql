-- Hashed password for admin user (password: admin123)
-- To generate: password_hash('admin123', PASSWORD_DEFAULT)
-- Hash value: $2y$10$rQW8ZGvJ8QH5KZIzT8kO9OYYJ8ZI5KZIzT8kO9OYYJ8ZI5KZIzT8kO9

-- Alternative generated hash using better approach
INSERT INTO users (name, phone, email, password, address, role, status) 
VALUES (
    'Administrator',
    '1234567890',
    'admin@example.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: admin123
    'Admin Office',
    'Admin',
    1
);