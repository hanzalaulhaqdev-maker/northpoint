-- NorthPoint Property Recovery — database schema
CREATE DATABASE IF NOT EXISTS northpoint_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE northpoint_db;

CREATE TABLE IF NOT EXISTS inquiries (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(160) NOT NULL,
    property_type ENUM('residential','commercial') NOT NULL DEFAULT 'residential',
    service VARCHAR(80) NOT NULL,
    address VARCHAR(255) DEFAULT NULL,
    message TEXT,
    is_emergency TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('new','read','archived') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admin_users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
