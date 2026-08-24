-- Student Freelancing Hub database
-- Import this file in phpMyAdmin.

CREATE DATABASE IF NOT EXISTS student_freelancing_hub
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE student_freelancing_hub;

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(100) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Run this statement once for an existing database created before image uploads were added.
ALTER TABLE services ADD COLUMN IF NOT EXISTS image VARCHAR(255) DEFAULT NULL AFTER icon;

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Test account: username = admin, password = admin123
INSERT INTO admins (username, password)
VALUES (
    'admin',
    '$2y$10$ExbE42HVB8ZXLmVEUZg3HuDB8j5TEe3vFwPH6ORveFYGWWX5MLeoa'
)
ON DUPLICATE KEY UPDATE username = username;
