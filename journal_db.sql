-- Create database
CREATE DATABASE IF NOT EXISTS journal_db;

-- Use the database
USE journal_db;

-- Create journal table
CREATE TABLE IF NOT EXISTS journal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    entry_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data (optional)
INSERT INTO journal (title, content) VALUES 
('My First Entry', 'This is my first journal entry. Today was a great day!'),
('Learning PHP', 'I am learning how to connect PHP with MySQL database. It\'s fascinating!');