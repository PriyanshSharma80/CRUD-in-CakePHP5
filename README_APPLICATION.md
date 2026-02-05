# CakePHP 5 CRUD Application with Admin/User Roles

## Project Overview
This is a complete CakePHP 5 web application with clear Admin and User role separation, featuring authentication, CRUD operations, and session tracking.

## Features Implemented

### 1. Authentication System
- **Admin Login**: Pre-inserted admin credentials (admin@example.com / admin123)
- **User Registration**: Users can register with automatic "User" role assignment
- **Role-based Redirects**: Admin → Admin Dashboard, User → User Dashboard
- **Session Management**: Automatic session tracking on login/logout

### 2. User Dashboard
- Welcome message with user name
- Profile summary (email, phone, address, status)
- Last login time display
- Quick actions: View Profile, Update Profile, Logout

### 3. Admin Dashboard
- User management table (excluding admin records)
- AJAX-based CRUD operations
- Status management (activate/deactivate users)
- Password change capability
- Session/device tracking view
- Recent login activity display

### 4. Security Features
- Secure password hashing
- Status-based login blocking
- Admin protection (cannot be edited/deleted from UI)
- CSRF protection enabled

## Database Structure

### Users Table
```sql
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
```

### Sessions Table
```sql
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
```

## Installation Instructions

### Prerequisites
- XAMPP installed and running
- Composer installed
- PHP 8.2+

### Step 1: Database Setup
```bash
# Navigate to project directory
cd C:\xampp\htdocs\cakephp-crud-session\cakephp-app

# Create database (if not already done)
mysql -u root -e "CREATE DATABASE IF NOT EXISTS cakephp_crud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Import database structure
mysql -u root cakephp_crud < database_setup.sql

# Insert admin user (if not already done)
mysql -u root cakephp_crud < admin_insert.sql
```

### Step 2: Start the Application
```bash
# Navigate to cakephp-app directory
cd C:\xampp\htdocs\cakephp-crud-session\cakephp-app

# Start development server
bin/cake server
```

The application will be available at: `http://localhost:8765`

## Default Admin Credentials
- **Email**: admin@example.com
- **Password**: admin123

## Application URLs
- **Registration**: `/users/register`
- **Login**: `/users/login`
- **User Dashboard**: `/users/dashboard` (after login)
- **Admin Dashboard**: `/admin/dashboard` (admin only)
- **User Management**: `/admin/index` (admin only)

## File Structure

### Controllers
- `src/Controller/AppController.php` - Base controller with authentication
- `src/Controller/UsersController.php` - User registration, login, dashboard, profile
- `src/Controller/AdminController.php` - Admin dashboard and user management

### Models
- `src/Model/Table/UsersTable.php` - User model with validation
- `src/Model/Table/SessionsTable.php` - Session tracking model
- `src/Model/Entity/User.php` - User entity
- `src/Model/Entity/Session.php` - Session entity

### Templates
- `templates/layout.php` - Main layout with Bootstrap
- `templates/Users/` - User-related views (login, register, dashboard, profile)
- `templates/Admin/` - Admin-related views (dashboard, user management)

### Configuration
- `config/app_local.php` - Database configuration
- `config/plugins.php` - Authentication plugin loaded
- `src/Application.php` - Authentication middleware setup

## Key Features Explained

### Authentication Flow
1. User enters credentials at `/users/login`
2. System validates against users table
3. Checks user status (blocked if inactive)
4. Creates session record with device info
5. Redirects based on role (Admin/User)

### Session Tracking
Every login automatically records:
- IP address
- Browser type
- Operating system
- Device type (Mobile/Desktop)
- Session ID
- Login/logout timestamps

### Admin Controls
Admin can perform AJAX-based operations:
- Change user status (activate/deactivate)
- Update user password
- View user session history
- Full CRUD operations
- No admin records appear in user listings

### Security Measures
- All registrations create "User" role only
- Admin accounts cannot be created from UI
- Passwords are securely hashed
- CSRF protection enabled
- Admin records protected from deletion/editing

## Technologies Used
- **Backend**: CakePHP 5
- **Database**: MySQL
- **Frontend**: Bootstrap 5, jQuery, AJAX
- **Authentication**: CakePHP Authentication Plugin
- **Server**: XAMPP (Apache + MySQL)

This application provides a complete, production-ready CRUD system with proper role-based access control and comprehensive user management features.