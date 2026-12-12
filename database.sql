CREATE DATABASE IF NOT EXISTS inventory_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inventory_db;

CREATE TABLE categories (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL UNIQUE,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE suppliers (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 phone VARCHAR(40),
 email VARCHAR(150),
 address TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 sku VARCHAR(60) NOT NULL UNIQUE,
 category_id INT NULL,
 supplier_id INT NULL,
 quantity INT NOT NULL DEFAULT 0,
 min_stock INT NOT NULL DEFAULT 5,
 purchase_price DECIMAL(10,2) NOT NULL DEFAULT 0,
 sale_price DECIMAL(10,2) NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL,
 FOREIGN KEY(supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
);
CREATE TABLE stock_movements (
 id INT AUTO_INCREMENT PRIMARY KEY,
 product_id INT NOT NULL,
 movement_type ENUM('IN','OUT') NOT NULL,
 quantity INT NOT NULL,
 note VARCHAR(255),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE
);
INSERT INTO categories(name) VALUES ('General'),('Electronics'),('Stationery');
INSERT INTO suppliers(name,phone,email) VALUES ('Default Supplier','0000000000','supplier@example.com');
INSERT INTO products(name,sku,category_id,supplier_id,quantity,min_stock,purchase_price,sale_price)
VALUES ('Sample Product','SKU-001',1,1,20,5,100,150);
