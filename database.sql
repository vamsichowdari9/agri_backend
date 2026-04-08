-- Create Database
CREATE DATABASE IF NOT EXISTS agrisense_db;
USE agrisense_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    phone_number VARCHAR(10) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('Farmer', 'Vendor') NOT NULL,
    state VARCHAR(50),
    district VARCHAR(50),
    village VARCHAR(50),
    profile_pic_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Shops Table
CREATE TABLE IF NOT EXISTS shops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    owner_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    village VARCHAR(50) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(15) NOT NULL,
    image_url VARCHAR(255),
    FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price VARCHAR(20) NOT NULL,
    is_available BOOLEAN DEFAULT TRUE,
    image_url VARCHAR(255),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

-- Scans (Plant History) Table
CREATE TABLE IF NOT EXISTS scans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    plant_name VARCHAR(50) NOT NULL,
    disease_name VARCHAR(100) NOT NULL,
    confidence FLOAT NOT NULL,
    description TEXT,
    cure TEXT,
    image_url VARCHAR(255) NOT NULL,
    scan_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Disease Info (Knowledge Base) Table
CREATE TABLE IF NOT EXISTS disease_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    plant_name VARCHAR(50) NOT NULL,
    description TEXT,
    cure TEXT
);

-- Notifications Table
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('Alert', 'Info', 'Message') DEFAULT 'Info',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Messages Table (Farmer-Vendor Chat)
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Crop Advice Table
CREATE TABLE IF NOT EXISTS crop_advice (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    category VARCHAR(50),
    min_temp FLOAT,
    max_temp FLOAT,
    ideal_condition VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Mock Data for Testing
INSERT INTO disease_info (name, plant_name, description, cure) VALUES 
('Tomato Early Blight', 'Tomato', 'Early blight is a common tomato disease...', 'Apply fungicide, remove infected leaves.'),
('Healthy Plant', 'All', 'The plant shows no signs of disease.', 'Continue regular watering and care.');

INSERT INTO crop_advice (title, content, category) VALUES
('Ideal Planting Time', 'Early spring is the best time to plant tomatoes in your region.', 'General'),
('Fertilizer Tip', 'Use nitrogen-rich fertilizers during the initial growth phase.', 'Fertilizer');
