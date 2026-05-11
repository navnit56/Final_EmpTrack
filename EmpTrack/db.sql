-- Create Database
CREATE DATABASE IF NOT EXISTS EmpTrack;
USE EmpTrack;

-- =========================================
-- TABLE: emp_table
-- =========================================
CREATE TABLE emp_table (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(250) NOT NULL,
    mobile VARCHAR(15) NULL,
    profile_img VARCHAR(255) NULL,
    role VARCHAR(20) DEFAULT 'employee',
    status ENUM('active', 'inactive') DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    emp_id VARCHAR(50) NULL
);

-- =========================================
-- TABLE: attendance
-- =========================================
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    punch_in TIME NULL,
    punch_out TIME NULL,
    working_hours VARCHAR(50) NULL,
    overtime_hours VARCHAR(20) NULL,
    late_time VARCHAR(20) NULL,
    status ENUM('Present', 'Absent', 'Late') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_attendance_employee
    FOREIGN KEY (employee_id)
    REFERENCES emp_table(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

-- =========================================
-- TABLE: employee_activity
-- =========================================
CREATE TABLE employee_activity (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    login_time DATETIME NOT NULL,
    logout_time DATETIME NULL,
    ip_address VARCHAR(50) NULL,
    device_info TEXT NULL,

    CONSTRAINT fk_activity_employee
    FOREIGN KEY (employee_id)
    REFERENCES emp_table(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);
