# School Encoding Module - MVC Refactored

This is a refactored version of the School Encoding Module web application,
reorganized using the Model-View-Controller (MVC) architecture pattern.

# Installation & Setup

1. Prerequisites
   - PHP 7.4 or higher
   - MySQL Server
   - Web server (Apache with mod_rewrite recommended)

2. Database Setup
   - Create a database named 'school' in MySQL
   - Import the provided school.sql file into the database
   - Default credentials will be set up by the import

3. Configuration
   - Update database credentials in app/core/Database.php if needed:
     - DB_HOST: localhost
     - DB_USER: root
     - DB_PASSWORD: (empty by default)
     - DB_NAME: school

4. Access the Application
   - Navigate to: http://localhost/path/to/public/index.php
   - Default login credentials:
     - Username: admin
     - Password: admin123

# File Structure

Santos_Brandon_MVC_Refactor/
├── app/
│ ├── controllers/ (Request handlers and business logic flow)
│ │ ├── AuthController.php
│ │ ├── HomeController.php
│ │ ├── SubjectController.php
│ │ ├── ProgramController.php
│ │ └── UserController.php
│ │
│ ├── models/ (Data access and database operations)
│ │ ├── User.php
│ │ ├── Subject.php
│ │ └── Program.php
│ │
│ ├── core/ (Framework foundation classes)
│ │ ├── Database.php (Singleton database connection)
│ │ ├── Controller.php (Base controller with common methods)
│ │ ├── Auth.php (Authentication and authorization)
│ │ └── Session.php (Session management)
│ │
│ ├── helpers/ (Utility functions)
│ │ ├── FlashMessage.php (One-time messages)
│ │ ├── Redirect.php (HTTP redirects)
│ │ └── Validator.php (Input validation)
│ │
│ └── views/ (HTML presentation layer)
│ ├── auth/
│ │ └── login.php
│ ├── home/
│ │ └── index.php
│ ├── subjects/
│ │ ├── list.php
│ │ ├── new.php
│ │ └── edit.php
│ ├── programs/
│ │ ├── list.php
│ │ ├── new.php
│ │ └── edit.php
│ ├── users/
│ │ ├── list.php
│ │ ├── new.php
│ │ ├── edit.php
│ │ └── change_password.php
│ └── layouts/
│ ├── header.php
│ ├── navigation.php
│ └── footer.php
│
├── config/
│ └── config.php (Application configuration & autoloading)
│
├── public/
│ └── index.php (Front controller - single entry point)
│
├── vendor/ (PHP dependencies)
├── composer.json (PHP dependency management)
├── school.sql (Database schema and sample data)
└── README.txt (This file)

# Features Implemented

Authentication

- User login with session handling
- User logout with session cleanup
- Role-based access control (Admin, Staff, Teacher, Student)

Subject Management

- List subjects with search and sort
- Add new subjects
- Edit existing subjects
- Delete subjects

Program Management

- List programs with search and sort
- Add new programs
- Edit existing programs
- Delete programs

User Management (Admin Only)

- List all users
- Create new users with role assignment
- Edit user information and roles
- Delete users (except default admin)
- Prevent deletion of admin account (id=1)

Password Management

- Change password for logged-in users
- Verify current password before change
- Use bcrypt for password hashing

Security Features

- Prepared statements (MySQLi) prevent SQL injection
- Password hashing using bcrypt
- Session management with random ID regeneration
- Input validation and sanitization
- CSRF protection through session-based workflows

# Architecture Highlights

1. MODEL-VIEW-CONTROLLER SEPARATION
   - Models handle database operations and validation
   - Views contain only HTML presentation (no business logic)
   - Controllers coordinate requests and responses

2. SINGLE ENTRY POINT
   - All requests route through public/index.php
   - Clean URL structure: index.php?controller=subject&action=list

3. REUSABLE BASE CLASSES
   - Controller base class provides common functionality
   - Database singleton pattern ensures one connection
   - Session management centralized

4. HELPER CLASSES
   - Validator: Standardized input validation
   - FlashMessage: One-time notification messages
   - Redirect: Clean HTTP redirects

5. SECURE PASSWORD HANDLING
   - Passwords hashed with bcrypt (PASSWORD_BCRYPT)
   - No plaintext passwords stored
   - Safe password verification using password_verify()

# Access Rules

- Anonymous users: Can access login page only
- Logged-in users: Can view subjects, programs, change password
- Staff & Admin: Can manage subjects and programs
- Admin only: Can manage user accounts
- All users: Can change their own password

# Usage Examples

Login:
GET/POST index.php?controller=auth&action=login

View subjects:
GET index.php?controller=subject&action=index

Add subject:
GET index.php?controller=subject&action=new
POST index.php?controller=subject&action=new

Edit subject (id=3):
GET index.php?controller=subject&action=edit&id=3
POST index.php?controller=subject&action=edit&id=3

Delete subject (id=3):
GET index.php?controller=subject&action=delete&id=3

Change password:
GET index.php?controller=user&action=changePassword
POST index.php?controller=user&action=changePassword

# Database Credentials

Default Database:

- Name: school
- Host: localhost
- User: root
- Password: (empty)

Default Admin User:

- Username: admin
- Password: admin123
- Account Type: admin

# Notes

1. The application maintains backward compatibility with all previous features
2. All database queries use prepared statements for security
3. Sessions are regenerated on login to prevent fixation attacks
4. Flash messages are destroyed after display to prevent reuse
5. The default admin user (id=1) cannot be deleted

# Troubleshooting

If database connection fails:

- Check Database.php credentials match your MySQL setup
- Ensure 'school' database exists
- Verify MySQL server is running

If pages show "view file not found":

- Check app/views directory structure
- Verify file locations match controller render() calls
- Check file paths case-sensitivity (especially on Linux)

If login fails:

- Verify users table exists and has data
- Check that admin account exists with correct password hash
- Browser cookies enabled for session persistence

# Support

For issues or questions:

- Review error messages in browser console
- Check PHP error logs
- Verify all required files are present
- Test database connectivity separately

License: MIT
Author: Brandon Santos
