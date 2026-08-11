-- ============================================
-- Resident Management System
-- phpMyAdmin: Import this file (includes CREATE DATABASE + tables)
-- Local XAMPP: mysql -u root < database.sql
-- ============================================

CREATE DATABASE IF NOT EXISTS resident_management_system
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE resident_management_system;

-- --------------------------------------------
-- Users (admin, security, resident, visitor)
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','security','resident','visitor'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Visitors
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resident_id INT,
    visitor_name VARCHAR(100),
    unit_building VARCHAR(100),
    room_number VARCHAR(50),
    plate_number VARCHAR(30),
    qr_created_at DATE,
    phone VARCHAR(20),
    ic_passport VARCHAR(50),
    visit_date DATE,
    purpose TEXT,
    status ENUM('pending','checked_in','checked_out') DEFAULT 'pending',
    qr_code VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (resident_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Password reset email verification codes
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS password_reset_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    code_hash VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Visit logs (check-in / check-out)
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS visit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_id INT,
    check_in_time DATETIME,
    check_out_time DATETIME,
    scanned_by INT,
    FOREIGN KEY (visitor_id) REFERENCES visitors(id),
    FOREIGN KEY (scanned_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create accounts via the Register page (roles: Admin/Security, Resident, Visitor)
