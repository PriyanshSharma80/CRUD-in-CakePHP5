# Admin Login Troubleshooting Guide

## Issue: Admin cannot login with correct email and password

### Step 1: Check Database
Run these SQL commands to verify admin user exists:

```sql
USE cakephp_crud;
SELECT id, name, email, role, status FROM users WHERE role = 'Admin';
```

### Step 2: Verify Email
The default admin email is: **admin@example.com**

If you want to use Gmail instead:
```sql
UPDATE users SET email = 'admin@gmail.com' WHERE role = 'Admin';
```

### Step 3: Check Password
The password is: **admin123**

The password hash should be: `$2y$10$ntk/oD9I5PWaS.C0u0Nny.6nYqQAD2IrN5YOJhotICyoS7OzPSkpi`

If password hash is incorrect, update it:
```sql
UPDATE users SET password = '$2y$10$ntk/oD9I5PWaS.C0u0Nny.6nYqQAD2IrN5YOJhotICyoS7OzPSkpi' WHERE email = 'admin@example.com';
```

### Step 4: Check User Status
Admin user must have status = 1 (active):
```sql
UPDATE users SET status = 1 WHERE role = 'Admin';
```

### Step 5: Test Authentication
Try logging in with:
- Email: admin@example.com
- Password: admin123

### Step 6: Check Logs
If still failing, check debug logs in:
- `logs/debug.log`
- `logs/error.log`

### Common Issues:
1. **Wrong Email**: Make sure you're using admin@example.com (not your Gmail)
2. **Wrong Password**: Must be exactly "admin123" 
3. **Inactive User**: Status must be 1
4. **Database Connection**: Check if database exists and is accessible

### Quick Fix Scripts:
- Run `update_admin_to_gmail.sql` to use Gmail instead
- Run `check_admin.sql` to verify current admin setup
- Run `admin_password_update.sql` to fix password hash

### Login Page Shows:
The login form now displays admin credentials for easy reference.