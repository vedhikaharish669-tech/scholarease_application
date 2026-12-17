-- ScholarEase Scholarship Application System
-- MySQL Database Setup

CREATE DATABASE IF NOT EXISTS scholarease_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE scholarease_db;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender VARCHAR(20) NOT NULL,
    course VARCHAR(120) NOT NULL,
    institution VARCHAR(180) NOT NULL,
    annual_income DECIMAL(12,2) NOT NULL,
    academic_percentage DECIMAL(5,2) NOT NULL,
    scholarship_category VARCHAR(100) NOT NULL,
    application_status VARCHAR(30) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);