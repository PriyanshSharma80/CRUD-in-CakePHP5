-- Database consistency verification script
-- Run this to verify the database structure

USE cakephp_crud;

-- Check users table structure
DESCRIBE users;

-- Check sessions table structure  
DESCRIBE sessions;

-- Verify admin user exists
SELECT id, name, email, role, status, created FROM users WHERE role = 'Admin';

-- Check if password hash is correct format
SELECT email, password, LENGTH(password) as password_length FROM users WHERE role = 'Admin';

-- Verify foreign key constraint
SHOW CREATE TABLE sessions;

-- Check sample data
SELECT COUNT(*) as total_users FROM users;
SELECT COUNT(*) as total_sessions FROM sessions;
SELECT COUNT(*) as active_users FROM users WHERE status = 1;