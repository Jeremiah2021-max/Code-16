-- Create the database
CREATE DATABASE IF NOT EXISTS code16;
USE code16;

-- Users tableuserspasswordusernameusernameusernameusername
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user'
);
