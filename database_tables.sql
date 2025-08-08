-- Yango Clone Database Tables
-- This file contains all the SQL queries to create the necessary tables for the Yango clone application

-- Create database (uncomment if you need to create the database)
-- CREATE DATABASE IF NOT EXISTS dbgcxltbsdpgki;
-- USE dbgcxltbsdpgki;

-- Table 1: Users table for user registration and login
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table 2: Ride bookings table for storing ride requests
CREATE TABLE IF NOT EXISTS ride_bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pickup VARCHAR(255) NOT NULL,
    dropoff VARCHAR(255) NOT NULL,
    user_id INT,
    status ENUM('pending', 'confirmed', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending',
    fare DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Optional: Add indexes for better performance
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_ride_bookings_user_id ON ride_bookings(user_id);
CREATE INDEX idx_ride_bookings_status ON ride_bookings(status);
CREATE INDEX idx_ride_bookings_created_at ON ride_bookings(created_at);

-- Optional: Insert sample data (uncomment if needed)
-- INSERT INTO users (username, email, password) VALUES 
-- ('test_user', 'test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- INSERT INTO ride_bookings (pickup, dropoff, user_id, fare) VALUES 
-- ('123 Main St', '456 Oak Ave', 1, 25.50),
-- ('789 Pine Rd', '321 Elm St', 1, 18.75);
