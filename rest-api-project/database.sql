CREATE DATABASE rest_api_demo;
USE rest_api_demo;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO users (name, email, phone, status) VALUES 
('Jacob Balde', 'jacob@example.com', '123-456-7890', 'active'),
('Lesha Chalsea', 'lesa@example.com', '123-456-7891', 'active'),
('Reese Kenkai', 'reese@example.com', '123-456-7892', 'inactive');