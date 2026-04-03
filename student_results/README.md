# Student Results Management System

A complete web application for managing student results, built with PHP and MySQL.

## Features

### User Roles
- **Admin**: Full access to manage students, subjects, classes, results, and teachers
- **Teacher**: Can input and update student marks
- **Student**: Can view their own results

### Functional Features
- User authentication with secure password hashing
- CRUD operations for students, subjects, and classes
- Automatic grade calculation (A, B, C, D, F)
- Dashboard with statistics and performance charts
- Search and filter functionality
- Modern responsive UI with Tailwind CSS

## Installation

### Prerequisites
- XAMPP or WAMP (Apache + PHP + MySQL)
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Setup Steps

1. **Copy files to htdocs**
   ```
   C:\xampp\htdocs\student_results\
   ```

2. **Start Apache and MySQL** in XAMPP Control Panel

3. **Initialize Database**
   - Open browser and go to: `http://localhost/student_results/setup.php`
   - Click "Initialize Database" button

4. **Login**
   - Go to: `http://localhost/student_results/login.php`
   - Use demo credentials below

## Demo Credentials

| Role    | Email              | Password |
|---------|-------------------|----------|
| Admin   | admin@school.com  | password |
| Teacher | john@school.com   | password |
| Student | alice@student.com | password |

## Project Structure

```
student_results/
├── config/
│   ├── database.php      # Database connection
│   └── schema.sql       # Database schema
├── classes/
│   ├── User.php        # User management
│   ├── Student.php      # Student CRUD
│   ├── Subject.php      # Subject CRUD
│   ├── Result.php       # Results & grades
│   └── ClassModel.php   # Class management
├── pages/
│   ├── admin/           # Admin pages
│   │   ├── index.php    # Dashboard
│   │   ├── students.php # Manage students
│   │   ├── subjects.php # Manage subjects
│   │   ├── classes.php  # Manage classes
│   │   ├── results.php  # Manage results
│   │   └── teachers.php # Manage teachers
│   ├── teacher/         # Teacher pages
│   │   ├── index.php   # Dashboard
│   │   ├── enter_marks.php
│   │   └── results.php
│   └── student/        # Student pages
│       ├── index.php   # Dashboard
│       └── my_results.php
├── assets/
│   └── css/
│       └── style.css   # Custom styles
├── login.php           # Login page
├── register.php        # Registration
├── logout.php         # Logout handler
├── setup.php          # Database setup
└── index.php          # Entry point
```

## Grade Calculation

| Percentage | Grade |
|------------|-------|
| 90-100%    | A     |
| 80-89%     | B     |
| 70-79%     | C     |
| 60-69%     | D     |
| Below 60%  | F     |

## Security Features

- Password hashing with `password_hash()`
- Prepared statements (SQL injection prevention)
- Session-based authentication
- Role-based access control

## Tech Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: HTML5, Tailwind CSS, Bootstrap Icons
- **Design**: Modern, responsive UI

---

Developed by **swiftNova Technologies**
