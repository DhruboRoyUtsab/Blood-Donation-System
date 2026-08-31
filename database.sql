-- =========================================================
-- Blood Donation Coordination System - Database Schema
-- =========================================================
CREATE DATABASE IF NOT EXISTS blood_donation_system;
USE blood_donation_system;

-- ---------------------------------------------------------
-- USERS TABLE (Admin / Donor / Requester)
-- ---------------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','donor','requester') NOT NULL DEFAULT 'donor',
    blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') DEFAULT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    is_available TINYINT(1) NOT NULL DEFAULT 1,   -- donor availability toggle
    last_donation_date DATE DEFAULT NULL,
    remember_token VARCHAR(255) DEFAULT NULL,     -- used for "remember me" cookie
    status ENUM('active','blocked') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------
-- BLOOD REQUESTS TABLE (created by requesters)
-- ---------------------------------------------------------
CREATE TABLE blood_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    requester_id INT NOT NULL,
    patient_name VARCHAR(100) NOT NULL,
    blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
    units_needed INT NOT NULL DEFAULT 1,
    hospital VARCHAR(150) NOT NULL,
    urgency ENUM('low','medium','high','critical') NOT NULL DEFAULT 'medium',
    additional_info TEXT,
    status ENUM('pending','matched','fulfilled','cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (requester_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------
-- DONATIONS TABLE (a donor responding / pledging to a request)
-- ---------------------------------------------------------
CREATE TABLE donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT NOT NULL,
    request_id INT NOT NULL,
    status ENUM('pledged','completed','cancelled') NOT NULL DEFAULT 'pledged',
    donation_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (request_id) REFERENCES blood_requests(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------
-- Seed an admin account  (password: Admin@123)
-- ---------------------------------------------------------
INSERT INTO users (name, email, password, role, status)
VALUES ('System Admin', 'admin@blooddonation.com',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');
-- NOTE: the hash above corresponds to password "Admin@123"
-- (generated with PHP password_hash — see /public/hash_generator.php if you need a new one)
