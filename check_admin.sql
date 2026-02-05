-- Check current admin users in database
USE cakephp_crud;

-- Display all admin users
SELECT id, name, email, role, status FROM users WHERE role = 'Admin';

-- If you want to update admin email to Gmail, uncomment and run:
-- UPDATE users SET email = 'admin@gmail.com' WHERE role = 'Admin' AND email = 'admin@example.com';

-- Display result after update
-- SELECT id, name, email, role, status FROM users WHERE role = 'Admin';