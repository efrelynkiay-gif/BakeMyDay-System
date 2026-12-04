-- ============================================================
-- BAKERY MANAGEMENT SYSTEM - Database (MySQL / MariaDB, XAMPP)
-- Import via phpMyAdmin > Import
-- ============================================================

CREATE DATABASE IF NOT EXISTS bakery_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE bakery_db;

-- Drop in dependency order so the script can be re-run
DROP VIEW  IF EXISTS vw_daily_sales;
DROP VIEW  IF EXISTS vw_monthly_sales;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS ingredients;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

-- ---------- LOGIN ----------
CREATE TABLE users (
  user_id    INT AUTO_INCREMENT PRIMARY KEY,
  full_name  VARCHAR(100) NOT NULL,
  username   VARCHAR(50)  NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  role       ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- CATEGORY MANAGEMENT ----------
CREATE TABLE categories (
  category_id   INT AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(80) NOT NULL UNIQUE,
  description   VARCHAR(255)
) ENGINE=InnoDB;

-- ---------- PRODUCT MANAGEMENT + product stock ----------
CREATE TABLE products (
  product_id    INT AUTO_INCREMENT PRIMARY KEY,
  category_id   INT NOT NULL,
  product_name  VARCHAR(100) NOT NULL,
  price         DECIMAL(10,2) NOT NULL CHECK (price >= 0),
  stock_qty     INT NOT NULL DEFAULT 0 CHECK (stock_qty >= 0),
  reorder_level INT NOT NULL DEFAULT 5,
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(category_id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------- INVENTORY MANAGEMENT (ingredients) ----------
CREATE TABLE ingredients (
  ingredient_id   INT AUTO_INCREMENT PRIMARY KEY,
  ingredient_name VARCHAR(100) NOT NULL UNIQUE,
  unit            VARCHAR(20)  NOT NULL,            -- kg, L, pcs, etc.
  quantity        DECIMAL(10,2) NOT NULL DEFAULT 0,
  reorder_level   DECIMAL(10,2) NOT NULL DEFAULT 5,
  updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- ORDER MANAGEMENT ----------
CREATE TABLE orders (
  order_id      INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT NOT NULL,                       -- staff who recorded it
  customer_name VARCHAR(100) NOT NULL,
  order_date    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status        ENUM('pending','completed','cancelled') NOT NULL DEFAULT 'pending',
  total_amount  DECIMAL(10,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE order_items (
  order_item_id INT AUTO_INCREMENT PRIMARY KEY,
  order_id      INT NOT NULL,
  product_id    INT NOT NULL,
  quantity      INT NOT NULL CHECK (quantity > 0),
  unit_price    DECIMAL(10,2) NOT NULL,
  subtotal      DECIMAL(10,2) AS (quantity * unit_price) STORED,
  FOREIGN KEY (order_id)   REFERENCES orders(order_id)     ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(product_id) ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------- PAYMENT MANAGEMENT ----------
CREATE TABLE payments (
  payment_id     INT AUTO_INCREMENT PRIMARY KEY,
  order_id       INT NOT NULL,
  amount_paid    DECIMAL(10,2) NOT NULL,
  payment_method ENUM('cash','gcash','card') NOT NULL DEFAULT 'cash',
  payment_date   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- SALES REPORTS (views) ----------
CREATE VIEW vw_daily_sales AS
SELECT DATE(payment_date) AS sales_date,
       COUNT(DISTINCT order_id) AS total_orders,
       SUM(amount_paid) AS total_sales
FROM payments
GROUP BY DATE(payment_date);

CREATE VIEW vw_monthly_sales AS
SELECT DATE_FORMAT(payment_date, '%Y-%m') AS sales_month,
       COUNT(DISTINCT order_id) AS total_orders,
       SUM(amount_paid) AS total_sales
FROM payments
GROUP BY DATE_FORMAT(payment_date, '%Y-%m');

-- ============================================================
-- SAMPLE DATA
-- Demo logins: admin / admin123  and  staff1 / staff123
-- (SHA-256 for demo only; in PHP compare with hash('sha256', $input))
-- ============================================================
INSERT INTO users (full_name, username, password, role) VALUES
('Bakery Admin', 'admin',  SHA2('admin123', 256), 'admin'),
('Staff One',    'staff1', SHA2('staff123', 256), 'staff');

INSERT INTO categories (category_name, description) VALUES
('Bread',    'Loaves, rolls and buns'),
('Cakes',    'Whole cakes and slices'),
('Pastries', 'Croissants, danishes and pies');

INSERT INTO products (category_id, product_name, price, stock_qty, reorder_level) VALUES
(1, 'Pandesal (pack of 10)', 30.00, 50, 10),
(1, 'Ensaymada',             35.00, 30, 10),
(2, 'Chocolate Cake (whole)',650.00, 5,  2),
(2, 'Mocha Cake Slice',      90.00, 20,  5),
(3, 'Butter Croissant',      55.00, 25,  8);

INSERT INTO ingredients (ingredient_name, unit, quantity, reorder_level) VALUES
('All-purpose flour', 'kg',  40, 10),
('Sugar',             'kg',  25,  8),
('Butter',            'kg',  12,  4),
('Eggs',              'pcs', 120, 30),
('Yeast',             'kg',   3,  1);

INSERT INTO orders (user_id, customer_name, status, total_amount) VALUES
(2, 'Maria Santos', 'completed', 205.00),
(2, 'Juan Dela Cruz', 'pending', 650.00);

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(1, 1, 2, 30.00),
(1, 5, 1, 55.00),
(1, 4, 1, 90.00),
(2, 3, 1, 650.00);

INSERT INTO payments (order_id, amount_paid, payment_method) VALUES
(1, 205.00, 'cash');
