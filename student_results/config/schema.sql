-- Student Results Management System Database Schema
-- Database: student_results_db

-- Create database
CREATE DATABASE IF NOT EXISTS student_results_db;
USE student_results_db;

-- Users table (admin, teacher, student accounts)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'teacher', 'student') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Classes table
CREATE TABLE IF NOT EXISTS classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(50) NOT NULL,
    section VARCHAR(10) NOT NULL DEFAULT 'A',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    class_id INT NOT NULL,
    section VARCHAR(10) NOT NULL DEFAULT 'A',
    email VARCHAR(100),
    gender ENUM('male', 'female') DEFAULT 'male',
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Subjects table
CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    class_id INT NOT NULL,
    subject_code VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Results table
CREATE TABLE IF NOT EXISTS results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    marks_obtained DECIMAL(5,2) NOT NULL DEFAULT 0,
    grade VARCHAR(2) DEFAULT 'F',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    UNIQUE KEY unique_result (student_id, subject_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample data

-- Default admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('System Admin', 'admin@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('John Smith', 'john@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher'),
('Jane Doe', 'jane@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher');

-- Sample classes
INSERT INTO classes (class_name, section, description) VALUES 
('Class 1', 'A', 'First Year - Section A'),
('Class 1', 'B', 'First Year - Section B'),
('Class 2', 'A', 'Second Year - Section A'),
('Class 3', 'A', 'Third Year - Section A');

-- Sample students
INSERT INTO students (student_id, name, class_id, section, email, gender) VALUES 
('STU001', 'Alice Johnson', 1, 'A', 'alice@student.com', 'female'),
('STU002', 'Bob Williams', 1, 'A', 'bob@student.com', 'male'),
('STU003', 'Carol Brown', 1, 'B', 'carol@student.com', 'female'),
('STU004', 'David Miller', 2, 'A', 'david@student.com', 'male'),
('STU005', 'Emma Davis', 2, 'A', 'emma@student.com', 'female'),
('STU006', 'Frank Wilson', 3, 'A', 'frank@student.com', 'male'),
('STU007', 'Grace Taylor', 3, 'A', 'grace@student.com', 'female'),
('STU008', 'Henry Anderson', 4, 'A', 'henry@student.com', 'male');

-- Create student user accounts (password: student123)
INSERT INTO users (name, email, password, role) VALUES 
('Alice Johnson', 'alice@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('Bob Williams', 'bob@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student');

-- Sample subjects
INSERT INTO subjects (subject_name, class_id, subject_code) VALUES 
('Mathematics', 1, 'MATH101'),
('English', 1, 'ENG101'),
('Science', 1, 'SCI101'),
('Mathematics', 2, 'MATH102'),
('English', 2, 'ENG102'),
('Science', 2, 'SCI102'),
('Mathematics', 3, 'MATH201'),
('Physics', 3, 'PHY201'),
('Chemistry', 3, 'CHEM201'),
('Mathematics', 4, 'MATH301'),
('Physics', 4, 'PHY301'),
('Chemistry', 4, 'CHEM301');

-- Sample results
INSERT INTO results (student_id, subject_id, marks_obtained, grade) VALUES 
(1, 1, 85, 'B'), (1, 2, 92, 'A'), (1, 3, 78, 'C'),
(2, 1, 67, 'D'), (2, 2, 88, 'B'), (2, 3, 95, 'A'),
(3, 1, 72, 'C'), (3, 2, 65, 'D'), (3, 3, 81, 'B'),
(4, 4, 90, 'A'), (4, 5, 85, 'B'), (4, 6, 79, 'C'),
(5, 4, 55, 'F'), (5, 5, 68, 'D'), (5, 6, 82, 'B'),
(6, 7, 88, 'B'), (6, 8, 91, 'A'), (6, 9, 76, 'C'),
(7, 7, 94, 'A'), (7, 8, 87, 'B'), (7, 9, 89, 'B'),
(8, 10, 72, 'C'), (8, 11, 68, 'D'), (8, 12, 85, 'B');
