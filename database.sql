-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS product_db;
USE product_db;

-- Create the products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    category VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Optional: Insert dummy data
INSERT INTO products (name, price, quantity, category) VALUES
('iPhone 15 Pro', 999.00, 10, 'Electronics'),
('MacBook Air M2', 1199.00, 5, 'Electronics'),
('Coffee Mug', 15.50, 50, 'Home & Kitchen'),
('Wireless Mouse', 25.00, 20, 'Accessories');
