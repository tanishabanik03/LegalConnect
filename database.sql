-- LegalConnect database schema
-- Import this file in phpMyAdmin. It creates the database and required tables.
CREATE DATABASE IF NOT EXISTS legalconnect_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE legalconnect_db;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone VARCHAR(30) DEFAULT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','lawyer','client') NOT NULL DEFAULT 'client',
  status ENUM('active','inactive','pending','blocked') NOT NULL DEFAULT 'active',
  email_verified TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_users_role_status (role,status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS lawyer_profiles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  specialisation VARCHAR(120) NOT NULL,
  city VARCHAR(120) DEFAULT NULL,
  experience INT UNSIGNED NOT NULL DEFAULT 0,
  fee DECIMAL(10,2) NOT NULL DEFAULT 0,
  qualification VARCHAR(255) DEFAULT NULL,
  description TEXT,
  photo VARCHAR(255) DEFAULT NULL,
  approved TINYINT(1) NOT NULL DEFAULT 0,
  CONSTRAINT fk_lawyer_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_lawyer_search (approved,specialisation,city)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  client_id INT UNSIGNED NOT NULL,
  lawyer_id INT UNSIGNED NOT NULL,
  consultation_date DATE NOT NULL,
  consultation_time TIME NOT NULL,
  details TEXT NOT NULL,
  fee DECIMAL(10,2) NOT NULL DEFAULT 0,
  status ENUM('Pending','Accepted','Rejected','Cancelled','Completed') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_booking_client FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_booking_lawyer FOREIGN KEY (lawyer_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_booking_client (client_id,created_at),
  INDEX idx_booking_lawyer (lawyer_id,created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_id INT UNSIGNED NOT NULL,
  razorpay_order_id VARCHAR(100) NOT NULL,
  razorpay_payment_id VARCHAR(100) DEFAULT NULL,
  amount DECIMAL(10,2) NOT NULL,
  payment_status ENUM('Pending','Successful','Failed') NOT NULL DEFAULT 'Pending',
  paid_at DATETIME DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payment_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
  UNIQUE KEY uq_razorpay_order (razorpay_order_id),
  INDEX idx_payment_status (payment_status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contact_messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL,
  subject VARCHAR(255) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Initial administrator account.
-- Login: tanishabanik.03@gmail.com | Password: Admin@123
INSERT INTO users (name,email,phone,password,role,status,email_verified)
VALUES ('Tanisha Banik','tanishabanik.03@gmail.com',NULL,
'$2y$12$06qLqSM59CP.5Iwet2ERpOSJyPhwg10m21voDrQPYB1UPfc6ILHNi',
'admin','active',1)
ON DUPLICATE KEY UPDATE role='admin', status='active', email_verified=1;
