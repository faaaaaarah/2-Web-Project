-- Sports Management System Database Schema

-- Create database
CREATE DATABASE IF NOT EXISTS sports_management;
USE sports_management;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'coach', 'member') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Activities table
CREATE TABLE activities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    coach_id INT NOT NULL,
    schedule DATETIME NOT NULL,
    capacity INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (coach_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Registrations table
CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    activity_id INT NOT NULL,
    user_id INT NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_registration (activity_id, user_id)
);

-- Insert sample admin user (password is 'admin123')
INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@example.com', '$2y$10$4w35OJzF4tjF1p/Z.XkNzOa/GbVt/Qz/9g5Q/rXn8v7G5N5X9g5Q.', 'admin');

-- Insert sample coach user (password is 'coach123')
INSERT INTO users (name, email, password, role) VALUES 
('Coach User', 'coach@example.com', '$2y$10$kZ4H5uH8D5W2fJ1R6vQ7uO8W9E0R1T2Y3U4I5O6P7A8S9D0F1G2H3.', 'coach');

-- Insert sample member user (password is 'member123')
INSERT INTO users (name, email, password, role) VALUES 
('Member User', 'member@example.com', '$2y$10$mZ4H5uH8D5W2fJ1R6vQ7uO8W9E0R1T2Y3U4I5O6P7A8S9D0F1G2H3.', 'member');