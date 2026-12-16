-- BloodConnect Emergency Blood Network
-- Database: bloodconnect
-- Created for MCA Final Year Capstone Project

CREATE DATABASE IF NOT EXISTS bloodconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bloodconnect;

-- ============================================================
-- TABLE: users (Role-based: admin, donor, hospital, patient)
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','donor','hospital','patient') DEFAULT 'patient',
    phone VARCHAR(20),
    city VARCHAR(100),
    state VARCHAR(100),
    address TEXT,
    profile_photo VARCHAR(255) DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: donors
-- ============================================================
CREATE TABLE IF NOT EXISTS donors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    blood_group ENUM('A+','A-','B+','B-','O+','O-','AB+','AB-') NOT NULL,
    age INT NOT NULL,
    weight DECIMAL(5,2),
    gender ENUM('Male','Female','Other'),
    last_donation_date DATE DEFAULT NULL,
    total_donations INT DEFAULT 0,
    is_available TINYINT(1) DEFAULT 1,
    medical_conditions TEXT DEFAULT NULL,
    emergency_contact VARCHAR(20),
    registered_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================================
-- TABLE: blood_requests
-- ============================================================
CREATE TABLE IF NOT EXISTS blood_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    requester_id INT NOT NULL,
    patient_name VARCHAR(100) NOT NULL,
    blood_group ENUM('A+','A-','B+','B-','O+','O-','AB+','AB-') NOT NULL,
    units_required INT DEFAULT 1,
    hospital_name VARCHAR(150),
    city VARCHAR(100) NOT NULL,
    urgency ENUM('Normal','Urgent','Critical') DEFAULT 'Normal',
    contact_phone VARCHAR(20) NOT NULL,
    reason TEXT,
    status ENUM('Pending','Fulfilled','Cancelled') DEFAULT 'Pending',
    assigned_donor_id INT DEFAULT NULL,
    requested_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    fulfilled_at DATETIME DEFAULT NULL,
    FOREIGN KEY (requester_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================================
-- TABLE: donations (Donation history log)
-- ============================================================
CREATE TABLE IF NOT EXISTS donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT NOT NULL,
    request_id INT DEFAULT NULL,
    blood_group ENUM('A+','A-','B+','B-','O+','O-','AB+','AB-') NOT NULL,
    units_donated INT DEFAULT 1,
    donation_date DATE NOT NULL,
    donation_center VARCHAR(150),
    city VARCHAR(100),
    certificate_no VARCHAR(50) UNIQUE,
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE
);

-- ============================================================
-- TABLE: blood_inventory
-- ============================================================
CREATE TABLE IF NOT EXISTS blood_inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    blood_group ENUM('A+','A-','B+','B-','O+','O-','AB+','AB-') NOT NULL UNIQUE,
    units_available INT DEFAULT 0,
    units_reserved INT DEFAULT 0,
    last_updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: contact_messages
-- ============================================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    replied_at DATETIME DEFAULT NULL,
    submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: notifications
-- ============================================================
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info','success','warning','danger') DEFAULT 'info',
    is_read TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================================
-- SEED: Blood Inventory
-- ============================================================
INSERT INTO blood_inventory (blood_group, units_available, units_reserved) VALUES
('A+', 45, 5),
('A-', 12, 2),
('B+', 38, 8),
('B-', 9, 1),
('O+', 62, 10),
('O-', 8, 3),
('AB+', 21, 4),
('AB-', 6, 1);

-- ============================================================
-- SEED: Admin user (password: Admin@123)
-- ============================================================
INSERT INTO users (full_name, email, password, role, phone, city, state) VALUES
('Admin BloodConnect', 'admin@bloodconnect.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '9000000001', 'Mumbai', 'Maharashtra');

-- ============================================================
-- SEED: Sample donors
-- ============================================================
INSERT INTO users (full_name, email, password, role, phone, city, state) VALUES
('Aarav Sharma', 'aarav@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'donor', '+91 98765 00123', 'Mumbai', 'Maharashtra'),
('Priya Patel', 'priya@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'donor', '+91 98765 00456', 'Ahmedabad', 'Gujarat'),
('Rahul Verma', 'rahul@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'donor', '+91 98765 00789', 'Delhi', 'Delhi'),
('Sneha Nair', 'sneha@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'donor', '+91 98765 00234', 'Mumbai', 'Maharashtra'),
('Vikram Singh', 'vikram@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'donor', '+91 98765 00321', 'Pune', 'Maharashtra'),
('Deepika Menon', 'deepika@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'donor', '+91 98765 00432', 'Chennai', 'Tamil Nadu'),
('Arjun Reddy', 'arjun@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'donor', '+91 98765 00543', 'Hyderabad', 'Telangana');

INSERT INTO donors (user_id, blood_group, age, weight, gender, last_donation_date, total_donations, is_available) VALUES
(2, 'A+', 28, 70.5, 'Male', DATE_SUB(CURDATE(), INTERVAL 120 DAY), 3, 1),
(3, 'O+', 24, 58.0, 'Female', DATE_SUB(CURDATE(), INTERVAL 60 DAY), 1, 0),
(4, 'B+', 32, 75.0, 'Male', DATE_SUB(CURDATE(), INTERVAL 95 DAY), 5, 1),
(5, 'AB-', 27, 62.0, 'Female', DATE_SUB(CURDATE(), INTERVAL 200 DAY), 8, 1),
(6, 'O-', 30, 80.0, 'Male', DATE_SUB(CURDATE(), INTERVAL 40 DAY), 2, 0),
(7, 'B-', 22, 55.0, 'Female', DATE_SUB(CURDATE(), INTERVAL 150 DAY), 2, 1),
(8, 'AB+', 35, 85.0, 'Male', DATE_SUB(CURDATE(), INTERVAL 180 DAY), 10, 1);

-- ============================================================
-- SEED: Sample blood requests
-- ============================================================
INSERT INTO users (full_name, email, password, role, phone, city, state) VALUES
('Meera Shah', 'meera@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'patient', '+91 99000 11223', 'Mumbai', 'Maharashtra');

INSERT INTO blood_requests (requester_id, patient_name, blood_group, units_required, hospital_name, city, urgency, contact_phone, reason, status) VALUES
(9, 'Ravi Kapoor', 'O+', 2, 'Apollo Hospital', 'Mumbai', 'Critical', '+91 99000 11223', 'Accident - Emergency Surgery', 'Pending'),
(9, 'Sunita Devi', 'A+', 1, 'AIIMS Delhi', 'Delhi', 'Urgent', '+91 99000 11224', 'Cancer Treatment', 'Fulfilled'),
(9, 'Mohan Das', 'B-', 3, 'Fortis Hospital', 'Pune', 'Normal', '+91 99000 11225', 'Scheduled Surgery', 'Pending');
