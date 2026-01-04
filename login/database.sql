-- Create database
CREATE DATABASE IF NOT EXISTS weblab;

-- Use the database
USE weblab;

-- Create registration table for login
CREATE TABLE IF NOT EXISTS registration (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Create studentinfo table for search
CREATE TABLE IF NOT EXISTS studentinfo (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    FirstName VARCHAR(50) NOT NULL,
    Email VARCHAR(100) NOT NULL
);

-- Insert sample user for login
INSERT INTO registration (username, password) 
VALUES ('admin', 'admin123');

-- Insert sample students for search
INSERT INTO studentinfo (ID, FirstName, Email) VALUES 
(1, 'John', 'john@example.com'),
(2, 'Jane', 'jane@example.com'),
(3, 'Bob', 'bob@example.com');