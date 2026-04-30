-- Database Schema Fix for Warehouse Management System
-- Run this SQL script in your MySQL database (phpMyAdmin or MySQL console)

-- Add qty column to products table if it doesn't exist
ALTER TABLE products ADD COLUMN qty INT DEFAULT 0 AFTER price;

-- Add category column to products table if it doesn't exist  
ALTER TABLE products ADD COLUMN category VARCHAR(100) DEFAULT 'General' AFTER sku;

-- Add address column to customers table if it doesn't exist
ALTER TABLE customers ADD COLUMN address VARCHAR(255) AFTER phone;

-- Insert sample data if tables are empty
INSERT IGNORE INTO products (name, sku, price, qty, category) VALUES
('Laptop Pro', 'LP001', 999.99, 10, 'Electronics'),
('Wireless Mouse', 'WM001', 29.99, 50, 'Electronics'),
('Office Chair', 'OC001', 199.99, 5, 'Furniture'),
('Notebook Set', 'NS001', 12.99, 100, 'Stationery'),
('Coffee Maker', 'CM001', 79.99, 8, 'Appliances');

INSERT IGNORE INTO customers (name, email, phone, address) VALUES
('John Doe', 'john@example.com', '555-0123', '123 Main St, City, State'),
('Jane Smith', 'jane@example.com', '555-0124', '456 Oak Ave, Town, State'),
('Bob Johnson', 'bob@example.com', '555-0125', '789 Pine Rd, Village, State');

INSERT IGNORE INTO stores (store_name, location) VALUES
('Main Warehouse', '123 Storage St, Warehouse District'),
('Downtown Store', '456 Shopping Ave, Downtown'),
('Airport Kiosk', '789 Terminal Rd, Airport');

-- Verify the schema changes
DESCRIBE products;
DESCRIBE customers;
