-- Create Database
CREATE DATABASE IF NOT EXISTS appointments_db;

USE appointments_db;

-- Create Appointments Table
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL
);
