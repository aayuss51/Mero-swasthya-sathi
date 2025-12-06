-- Hospital Management System Database Schema
-- Run this SQL script in phpMyAdmin to create the database and tables

CREATE DATABASE IF NOT EXISTS hospital_management;
USE hospital_management;

-- Doctors Table
CREATE TABLE IF NOT EXISTS doctors (
    Doctor_ID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Specialization VARCHAR(100) NOT NULL,
    Email VARCHAR(100) UNIQUE NOT NULL,
    Phone VARCHAR(20) NOT NULL,
    Consultation_Fee DECIMAL(10, 2) NOT NULL,
    Availability_JSON TEXT NOT NULL,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    Updated_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Patients Table
CREATE TABLE IF NOT EXISTS patients (
    Patient_ID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100) UNIQUE NOT NULL,
    Phone VARCHAR(20) NOT NULL,
    Password_Hashed VARCHAR(255) NOT NULL,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    Updated_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Appointments Table
CREATE TABLE IF NOT EXISTS appointments (
    Appointment_ID INT AUTO_INCREMENT PRIMARY KEY,
    Patient_ID INT NOT NULL,
    Doctor_ID INT NOT NULL,
    Appointment_Date DATE NOT NULL,
    Start_Time TIME NOT NULL,
    End_Time TIME NOT NULL,
    Disease_Ailment VARCHAR(200) NOT NULL,
    Status ENUM('Pending', 'Approved', 'Cancelled') DEFAULT 'Pending',
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    Updated_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (Patient_ID) REFERENCES patients(Patient_ID) ON DELETE CASCADE,
    FOREIGN KEY (Doctor_ID) REFERENCES doctors(Doctor_ID) ON DELETE CASCADE,
    INDEX idx_date (Appointment_Date),
    INDEX idx_status (Status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin Table (for admin authentication)
CREATE TABLE IF NOT EXISTS admin (
    Admin_ID INT AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(50) UNIQUE NOT NULL,
    Password_Hashed VARCHAR(255) NOT NULL,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin (username: admin, password: admin@1234)
-- Password hash for 'admin@1234' using password_hash()
INSERT INTO admin (Username, Password_Hashed) 
VALUES ('admin', '$2y$10$H5BEkMzS/RrIRNrAFQbt7ex7DOrTNTNT1J4dHYRay/yxocVl/4cLe')
ON DUPLICATE KEY UPDATE Username=Username;

-- Insert sample doctors with availability
INSERT INTO doctors (Name, Specialization, Email, Phone, Consultation_Fee, Availability_JSON) VALUES
('Dr. Sarah Johnson', 'Cardiology', 'sarah.johnson@hospital.com', '555-0101', 150.00, '{"Monday": ["09:00-12:00", "14:00-17:00"], "Tuesday": ["09:00-12:00", "14:00-17:00"], "Wednesday": ["09:00-12:00"], "Thursday": ["09:00-12:00", "14:00-17:00"], "Friday": ["09:00-12:00"]}'),
('Dr. Michael Chen', 'Dermatology', 'michael.chen@hospital.com', '555-0102', 120.00, '{"Monday": ["10:00-13:00", "15:00-18:00"], "Tuesday": ["10:00-13:00"], "Wednesday": ["10:00-13:00", "15:00-18:00"], "Thursday": ["10:00-13:00"], "Friday": ["10:00-13:00", "15:00-18:00"]}'),
('Dr. Emily Rodriguez', 'Neurology', 'emily.rodriguez@hospital.com', '555-0103', 180.00, '{"Monday": ["08:00-11:00", "13:00-16:00"], "Tuesday": ["08:00-11:00"], "Wednesday": ["08:00-11:00", "13:00-16:00"], "Thursday": ["08:00-11:00"], "Friday": ["08:00-11:00", "13:00-16:00"]}'),
('Dr. James Wilson', 'Orthopedics', 'james.wilson@hospital.com', '555-0104', 160.00, '{"Monday": ["09:00-12:00"], "Tuesday": ["09:00-12:00", "14:00-17:00"], "Wednesday": ["09:00-12:00"], "Thursday": ["09:00-12:00", "14:00-17:00"], "Friday": ["09:00-12:00", "14:00-17:00"]}'),
('Dr. Lisa Anderson', 'Pediatrics', 'lisa.anderson@hospital.com', '555-0105', 130.00, '{"Monday": ["10:00-13:00", "15:00-18:00"], "Tuesday": ["10:00-13:00", "15:00-18:00"], "Wednesday": ["10:00-13:00"], "Thursday": ["10:00-13:00", "15:00-18:00"], "Friday": ["10:00-13:00"]}');



