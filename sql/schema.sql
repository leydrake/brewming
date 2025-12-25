-- Cat Cafe Database Schema
-- Run this file to create the database and tables

CREATE DATABASE IF NOT EXISTS catcafe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE catcafe;

-- Users table for admin authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Menu items table
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NULL,
    is_available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cats table
CREATE TABLE IF NOT EXISTS cats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NULL,
    breed VARCHAR(100) NULL,
    description TEXT,
    image VARCHAR(255) NULL,
    status VARCHAR(50) DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Messages table for contact form submissions
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data

-- Default admin user
-- Password: Admin123!
-- IMPORTANT: The password hash below is a placeholder.
-- After importing this schema, run: php sql/setup_admin.php
-- This will generate and set the correct password hash.
-- Alternatively, generate hash with: php -r "echo password_hash('Admin123!', PASSWORD_DEFAULT);"
-- Then update the users table with the generated hash.
INSERT INTO users (name, email, password_hash, role) VALUES
('Admin', 'admin@catcafe.com', '$2y$10$PLACEHOLDER.PLEASE.RUN.SETUP.SCRIPT.TO.GENERATE.REAL.HASH', 'admin');

-- Sample menu items
INSERT INTO menu_items (name, description, price, is_available) VALUES
('Catpuccino', 'Delicious cappuccino with a cat-themed latte art', 5.99, 1),
('Meow-cha Latte', 'Green tea latte with cat whisker design', 6.49, 1),
('Purr-fect Croissant', 'Buttery croissant that cats would approve of', 4.99, 1),
('Catnip Cookie', 'Special cookie treat for our feline friends (human-safe)', 3.99, 1);

-- Sample cats
INSERT INTO cats (name, age, breed, description, status) VALUES
('Whiskers', 3, 'Persian', 'A fluffy and friendly cat who loves attention. Whiskers is very calm and great with visitors.', 'available'),
('Mittens', 2, 'British Shorthair', 'Playful and energetic, Mittens loves to play with toys and chase laser pointers.', 'available'),
('Shadow', 4, 'Maine Coon', 'A gentle giant who loves to lounge around. Shadow is perfect for quiet cuddle sessions.', 'available'),
('Luna', 1, 'Siamese', 'Curious and vocal, Luna will chat with you all day long. She loves being the center of attention.', 'available');

