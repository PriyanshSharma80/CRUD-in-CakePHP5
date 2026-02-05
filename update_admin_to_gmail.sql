-- Update admin email to Gmail
-- Run this if you want to use admin@gmail.com instead of admin@example.com

USE cakephp_crud;

-- Update existing admin email
UPDATE users 
SET email = 'admin@gmail.com' 
WHERE role = 'Admin' AND email = 'admin@example.com';

-- Verify the update
SELECT id, name, email, role, status FROM users WHERE role = 'Admin';

-- Test credentials:
-- Email: admin@gmail.com
-- Password: admin123