SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS freshcart
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE freshcart;

CREATE USER IF NOT EXISTS 'freshcart'@'localhost' IDENTIFIED BY 'freshcart_heslo';
GRANT ALL PRIVILEGES ON freshcart.* TO 'freshcart'@'localhost';
FLUSH PRIVILEGES;

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  name VARCHAR(100) NOT NULL,
  role ENUM('consumer','supplier','admin','superadmin') NOT NULL DEFAULT 'consumer',
  is_approved TINYINT(1) NOT NULL DEFAULT 1,
  auth_version INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  supplier_id INT UNSIGNED NOT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT NULL,
  price DECIMAL(10,2) NOT NULL,
  unit VARCHAR(20) NOT NULL DEFAULT 'ks',
  image VARCHAR(255) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (supplier_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  consumer_id INT UNSIGNED NOT NULL,
  supplier_id INT UNSIGNED NOT NULL,
  status ENUM('pending','done') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (consumer_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (supplier_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NULL,
  product_name VARCHAR(150) NOT NULL,
  unit VARCHAR(20) NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);
-- hesla jsou dodavatel123, admin123 a konzument123
INSERT INTO users (email, password_hash, name, role, is_approved) VALUES
('dodavatel@freshcart.test', '$2y$10$tduK6Vea1E.qo7kA5ORt7.HGRxpnHYb0QgxhC4FgjzR7tN78wHHc.', 'Farma Novák', 'supplier', 1),
('admin@freshcart.test', '$2y$10$zq7aGUO1DXpM8Cdk4DCFc.0OmCsrMP4gY3uxl3CHwJMBBSTdCRCdm', 'Administrátor', 'admin', 1),
('superadmin@freshcart.test', '$2y$10$zq7aGUO1DXpM8Cdk4DCFc.0OmCsrMP4gY3uxl3CHwJMBBSTdCRCdm', 'Superadministrátor', 'superadmin', 1),
('konzument@freshcart.test', '$2y$10$kLtTzAc8gTmGa3zW8jMIHel9uVWDtTZmdlSt8TTiLj77M6X0bFGB6', 'Jan Konzument', 'consumer', 1);

INSERT INTO products (supplier_id, name, description, price, unit) VALUES
(1, 'Mléko', 'Čerstvé polotučné mléko', 29.90, 'l'),
(1, 'Voda', 'Pramenitá voda', 15.90, 'l'),
(1, 'Chleba', 'Kváskový chléb', 24.90, 'ks'),
(1, 'Jedlá soda', 'Jedlá soda', 24.90, 'ks');


