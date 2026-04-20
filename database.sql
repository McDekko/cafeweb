-- Cafe Ember Database Import
-- Run this file in phpMyAdmin or MySQL to create the cafe_db schema.

CREATE DATABASE IF NOT EXISTS cafe_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cafe_db;

-- Default login credentials:
-- Admin: admin@cafeember.local / admin123
-- User: sofia@cafeember.local / customer123

DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS menu;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE menu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  category VARCHAR(50) NOT NULL,
  price DECIMAL(8,2) NOT NULL,
  description TEXT NOT NULL,
  image VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total_price DECIMAL(10,2) NOT NULL,
  status VARCHAR(60) NOT NULL DEFAULT 'paid',
  created_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  menu_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (menu_id) REFERENCES menu(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  date DATE NOT NULL,
  time TIME NOT NULL,
  people INT NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  method VARCHAR(60) NOT NULL,
  status VARCHAR(60) NOT NULL,
  proof VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE site_visits (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ip_address VARCHAR(45) NOT NULL,
  path VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL,
  INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (name, email, password, role) VALUES
('Ember Admin', 'admin@cafeember.local', '$2y$12$5816WdSOi5DK9oTeLuXR0.kNuQYE7MvWQW6TobQeSGco1idk7q48G', 'admin'),
('Sofia Adams', 'sofia@cafeember.local', '$2y$12$0pC.gcQjGdbkueTZ63Xkyu7DAxrQz8UbgsSQrWy2q8CS/L58Nv09K', 'user');

INSERT INTO menu (name, category, price, description, image) VALUES
('Velvet Espresso', 'coffee', 4.80, 'Rich crema topped with subtle floral notes and a smooth finish.', 'coffee-1.svg'),
('Maple Latte', 'coffee', 5.40, 'Warm spice and maple sweetness in a silky oat milk latte.', 'coffee-2.svg'),
('Golden Chai', 'non-coffee', 5.10, 'Comforting chai with cardamom, ginger, and a light honey finish.', 'coffee-3.svg'),
('Hazelnut Mocha', 'coffee', 5.90, 'Cocoa-rich mocha with roasted hazelnut and cream.', 'coffee-4.svg'),
('Almond Croissant', 'food', 3.90, 'Buttery pastry with a crisp crust and nutty filling.', 'coffee-5.svg'),
('Berry Yogurt Bowl', 'snacks', 4.50, 'Creamy yogurt with seasonal berries and house granola.', 'coffee-6.svg');
