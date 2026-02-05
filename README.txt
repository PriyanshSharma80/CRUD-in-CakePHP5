# CakePHP 5 – User Management System (Admin & User)

A real-world user management web application built using **CakePHP 5** with
secure authentication, role-based access control, session & device tracking,
and AJAX-based admin operations.

This project demonstrates practical backend development concepts used in
modern PHP applications.

---

## Features

### Authentication & Authorization
- Login / Logout using CakePHP Authentication plugin
- Secure password hashing
- Role-based access:
  - **Admin**
  - **User**
- Single login page for Admin & User
- Block login if user status is inactive

---

### User Features
- User registration (only `User` role allowed)
- Login after registration
- User dashboard:
  - Welcome message
  - Profile summary
  - Last login time
  - Account status
- Update profile
- Logout

---

### Admin Features
- Admin login (admin is pre-created in database)
- Admin dashboard (Admin data is NOT shown in user list)
- View all users in tabular format
- Columns:
  - Name
  - Phone
  - Email
  - Address
  - Login Time
  - Logout Time
  - Status (Active / Inactive)
- Change user status (1 ↔ 0)
- Inactive users cannot log in
- Change admin password
- View user session & device details
- AJAX-based CRUD operations (no page reload)

---

Tech Stack:
Backend: CakePHP 5, PHP 8.2

Frontend: HTML, Bootstrap, jQuery

AJAX: jQuery AJAX

Database: MySQL

Server: Apache (XAMPP)
Note: for Windows users first run cakephp server in your project folder [Command:php bin\cake.php server]