-- Astrology Project Database Schema
-- Use this to create your database in XAMPP (phpMyAdmin)

CREATE DATABASE IF NOT EXISTS `astro_kausik_db`;
USE `astro_kausik_db`;

-- 1. Table for Admin Users
CREATE TABLE IF NOT EXISTS `admin_users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Table for Leads (Users who use calculators)
CREATE TABLE IF NOT EXISTS `leads` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(100),
    `gender` ENUM('male', 'female', 'other'),
    `dob` DATE,
    `tob` TIME,
    `birth_place` VARCHAR(150),
    `latitude` DECIMAL(10, 8),
    `longitude` DECIMAL(11, 8),
    `phone` VARCHAR(20),
    `email` VARCHAR(100),
    `calculation_type` VARCHAR(50), -- e.g., 'kundli', 'matching'
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Table for Appointments
CREATE TABLE IF NOT EXISTS `appointments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100),
    `phone` VARCHAR(20),
    `email` VARCHAR(100),
    `service` VARCHAR(100),
    `message` TEXT,
    `appointment_date` DATE,
    `status` ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Table for API Token Caching (To save API calls)
CREATE TABLE IF NOT EXISTS `api_tokens` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `token_type` VARCHAR(50),
    `access_token` TEXT,
    `expires_at` INT,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 5. Table for Blogs
CREATE TABLE IF NOT EXISTS `blogs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `content` LONGTEXT NOT NULL,
    `image` VARCHAR(255),
    `author` VARCHAR(100) DEFAULT 'Admin',
    `status` ENUM('published', 'draft') DEFAULT 'published',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 6. Table for Newsletter Subscriptions
CREATE TABLE IF NOT EXISTS `newsletters` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `status` ENUM('active', 'unsubscribed') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Admin User (Password is 'admin123' - Change later)
INSERT INTO `admin_users` (`username`, `password`) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
