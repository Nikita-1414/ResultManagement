-- schema.sql
-- Run this file in MySQL (paste in phpMyAdmin)
-- This will create the database and tables

CREATE DATABASE IF NOT EXISTS ResultManagement;
USE ResultManagement;

-- Students login table
CREATE TABLE IF NOT EXISTS Students (
    StudentID VARCHAR(20) PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL,   -- hashed password
    Class VARCHAR(20) NOT NULL        -- e.g., "6AIML-A"
);

-- Results table
CREATE TABLE IF NOT EXISTS Results (
    ResultID INT AUTO_INCREMENT PRIMARY KEY,
    StudentID VARCHAR(20) NOT NULL,
    Name VARCHAR(100),
    Semester INT NOT NULL,
    Class VARCHAR(20),
    Subject1 INT DEFAULT 0,   -- Maths
    Subject2 INT DEFAULT 0,   -- Physics
    Subject3 INT DEFAULT 0,   -- Web Technologies
    Subject4 INT DEFAULT 0,   -- DBMS
    Subject5 INT DEFAULT 0,   -- OS
    TotalMarks INT,
    Percentage DECIMAL(5,2),
    Grade VARCHAR(5),          -- A, B, C, D, F
    FOREIGN KEY (StudentID) REFERENCES Students(StudentID)
);

-- Sample students (password = "pass123" hashed)
INSERT INTO Students VALUES
('STU001', 'Rahul Sharma',   'rahul@mait.ac.in',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '6AIML-A'),
('STU002', 'Priya Singh',    'priya@mait.ac.in',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '6AIML-A'),
('STU003', 'Amit Kumar',     'amit@mait.ac.in',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '6AIML-B'),
('STU004', 'Sneha Gupta',    'sneha@mait.ac.in',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '6AIML-B');

-- Sample results (Semester 5 and 6)
INSERT INTO Results (StudentID, Name, Semester, Class, Subject1, Subject2, Subject3, Subject4, Subject5, TotalMarks, Percentage, Grade) VALUES
('STU001', 'Rahul Sharma',  5, '6AIML-A', 78, 82, 88, 75, 80, 403, 80.60, 'A'),
('STU001', 'Rahul Sharma',  6, '6AIML-A', 85, 79, 91, 88, 84, 427, 85.40, 'A'),
('STU002', 'Priya Singh',   5, '6AIML-A', 90, 88, 95, 92, 89, 454, 90.80, 'A+'),
('STU002', 'Priya Singh',   6, '6AIML-A', 87, 85, 93, 90, 88, 443, 88.60, 'A'),
('STU003', 'Amit Kumar',    5, '6AIML-B', 65, 70, 72, 68, 66, 341, 68.20, 'B'),
('STU004', 'Sneha Gupta',   6, '6AIML-B', 72, 75, 80, 78, 74, 379, 75.80, 'B+');
