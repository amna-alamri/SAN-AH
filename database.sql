-- database.sql : SAN'AH database (Part 4)
-- Run this file in phpMyAdmin (SQL tab) or: mysql -u root < database.sql

CREATE DATABASE IF NOT EXISTS sanah_db;
USE sanah_db;

DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS seller_requests;
DROP TABLE IF EXISTS questionnaire_responses;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS cart_items;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS sellers;

-- Table 1: products (same data as the catalogue array in cart.js)
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(6,2) NOT NULL CHECK (price > 0),
  category VARCHAR(50) NOT NULL,
  image VARCHAR(50) NOT NULL
);

-- Table 2: sellers (same data as the Seller objects in sellers.js)
CREATE TABLE sellers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  city VARCHAR(50) NOT NULL,
  category VARCHAR(50) NOT NULL,
  rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5)
);

-- Table 3: cart_items (same data as the CartItem objects in cart.js)
CREATE TABLE cart_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  quantity INT NOT NULL CHECK (quantity > 0),
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

INSERT INTO products (name, price, category, image) VALUES
('Handcrafted Omani Pottery Set', 10.00, 'Art & Crafts', 'product1.jpg'),
('Handcrafted Crochet Amigurumi Toys', 3.00, 'Art & Crafts', 'product2.jpg'),
('Organic Raw Honey', 40.00, 'Food', 'product3.jpg'),
('Embroidered Abaya', 35.00, 'Fashion', 'abayaa.jpg'),
('Woven Home Decor Basket', 12.50, 'Decor', 'decor1.jpg');

INSERT INTO sellers (name, city, category, rating) VALUES
('Teen and Athar', 'Bahla', 'Art & Crafts', 5),
('Yarn and Stories', 'Muscat', 'Art & Crafts', 4),
('Nature''s Taste', 'Suhar', 'Food', 4),
('Salalah Threads', 'Salalah', 'Fashion', 5),
('Nizwa Decor House', 'Nizwa', 'Decor', 3);

INSERT INTO cart_items (product_id, quantity) VALUES
(1, 1), (2, 2), (3, 1), (4, 1), (5, 3);

-- ---------- Tables filled by the forms of the website ----------

-- Share Your Experience form
CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(40) NOT NULL,
  customer_email VARCHAR(100) NOT NULL,
  review_type VARCHAR(10) NOT NULL,
  category VARCHAR(30) NOT NULL,
  item_name VARCHAR(60) NOT NULL,
  rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
  liked VARCHAR(60),
  comment VARCHAR(300) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Questionnaire form
CREATE TABLE questionnaire_responses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(60) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  heard VARCHAR(30) NOT NULL,
  category VARCHAR(30) NOT NULL,
  likes VARCHAR(100),
  satisfaction INT NOT NULL CHECK (satisfaction BETWEEN 1 AND 10),
  comment VARCHAR(300) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Become a Seller form (creators page)
CREATE TABLE seller_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(60) NOT NULL,
  email VARCHAR(100) NOT NULL,
  business_name VARCHAR(80) NOT NULL,
  product_type VARCHAR(30) NOT NULL,
  story VARCHAR(500) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Delivery & Payment form (cart page)
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(60) NOT NULL,
  delivery_method VARCHAR(20) NOT NULL,
  address VARCHAR(200),
  city VARCHAR(30) NOT NULL,
  payment_method VARCHAR(30) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact Us form
CREATE TABLE contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  email VARCHAR(100) NOT NULL,
  subject VARCHAR(100) NOT NULL,
  message VARCHAR(500) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO reviews (customer_name, customer_email, review_type, category, item_name, rating, liked, comment) VALUES
('Aisha Said', 'aisha@example.com', 'product', 'art', 'Handcrafted Omani Pottery Set', 5, 'quality, price', 'Beautiful pottery and very well packed.'),
('Salim Hamed', 'salim@example.com', 'seller', 'food', 'Nature''s Taste', 4, 'quality', 'Fresh honey and fast replies from the seller.'),
('Maryam Khalid', 'maryam@example.com', 'product', 'fashion', 'Embroidered Abaya', 5, 'quality, delivery', 'The embroidery is lovely and the size was perfect.'),
('Khalid Nasser', 'khalid@example.com', 'product', 'decor', 'Woven Home Decor Basket', 3, 'price', 'Nice basket but the delivery was a little slow.'),
('Huda Salim', 'huda@example.com', 'seller', 'art', 'Yarn and Stories', 4, 'quality, delivery', 'Cute crochet toys, my daughter loves them.');

INSERT INTO questionnaire_responses (full_name, email, phone, heard, category, likes, satisfaction, comment) VALUES
('Aisha Al Said', 'aisha@example.com', '91234567', 'Social media', 'Art & Crafts', 'Unique products', 9, 'I love finding local handmade products in one place.'),
('Salim Al Hinai', 'salim@example.com', '71234567', 'Friends', 'Food', 'Fair prices', 8, 'Prices are fair and the website is easy to use.'),
('Maryam Al Balushi', 'maryam@example.com', '92345678', 'Search engine', 'Fashion & Clothing', 'Supporting local makers', 10, 'Great idea to support Omani women and small shops.'),
('Khalid Al Rashdi', 'khalid@example.com', '72345678', 'Social media', 'Home Decor', 'Unique products, Fair prices', 7, 'Please add more decor products and more photos.'),
('Huda Al Riyami', 'huda@example.com', '93456789', 'Friends', 'Art & Crafts', 'Supporting local makers', 9, 'The seller pages helped me to choose the shop.');

INSERT INTO seller_requests (full_name, email, business_name, product_type, story) VALUES
('Fatma Al Harthy', 'fatma@example.com', 'Fatma Crochet', 'handmade', 'I make crochet toys and bags at home in Nizwa.'),
('Ahmed Al Kindi', 'ahmed@example.com', 'Kindi Honey', 'food', 'Natural honey from my family farm in Rustaq.'),
('Zainab Al Lawati', 'zainab@example.com', 'Zainab Abayas', 'fashion', 'Hand embroidered abayas made to order in Muscat.'),
('Said Al Mamari', 'said@example.com', 'Mamari Pottery', 'handmade', 'Traditional pottery made in Bahla with local clay.'),
('Noor Al Busaidi', 'noor@example.com', 'Noor Soaps', 'beauty', 'Natural soaps and body butter without chemicals.');

INSERT INTO orders (customer_name, delivery_method, address, city, payment_method) VALUES
('Aisha Al Said', 'delivery', 'Seeb, Al Hail, street 12, house 5', 'muscat', 'cash_on_delivery'),
('Salim Al Hinai', 'pickup', '', 'nizwa', 'online'),
('Maryam Al Balushi', 'delivery', 'Salalah, Saada, house 20', 'salalah', 'cash_on_delivery'),
('Khalid Al Rashdi', 'delivery', 'Sohar, Al Tareef, house 8', 'sohar', 'online'),
('Huda Al Riyami', 'pickup', '', 'muscat', 'cash_on_delivery');

INSERT INTO contact_messages (name, email, subject, message) VALUES
('Aisha Said', 'aisha@example.com', 'Question', 'Do you deliver to Salalah and how long does it take?'),
('Salim Hamed', 'salim@example.com', 'Seller', 'How can I add my shop to the website?'),
('Maryam Khalid', 'maryam@example.com', 'Order', 'I want to change the address of my order.'),
('Khalid Nasser', 'khalid@example.com', 'Idea', 'Please add a section for gift boxes.'),
('Huda Salim', 'huda@example.com', 'Thanks', 'Thank you for the fast delivery, I am very happy.');

-- Login / Register forms (buyers and sellers). Passwords are stored as hashes, never as plain text.
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  account_type VARCHAR(10) NOT NULL,
  name VARCHAR(60) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  city VARCHAR(30) NOT NULL,
  product_type VARCHAR(30),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (email, account_type)
);

-- The password of all sample accounts is: Test1234
INSERT INTO users (account_type, name, email, phone, password_hash, city, product_type) VALUES
('customer', 'Aisha Al Said', 'aisha@example.com', '91234567', '$2y$10$zn1Icn3LA/b8XAmYazjr4uFpjKs6KTt7RN8F0RcGJMgmiu/0OztJC', 'muscat', NULL),
('customer', 'Salim Al Hinai', 'salim@example.com', '71234567', '$2y$10$zn1Icn3LA/b8XAmYazjr4uFpjKs6KTt7RN8F0RcGJMgmiu/0OztJC', 'nizwa', NULL),
('customer', 'Maryam Al Balushi', 'maryam@example.com', '92345678', '$2y$10$zn1Icn3LA/b8XAmYazjr4uFpjKs6KTt7RN8F0RcGJMgmiu/0OztJC', 'salalah', NULL),
('seller', 'Teen and Athar', 'teen@example.com', '93456789', '$2y$10$zn1Icn3LA/b8XAmYazjr4uFpjKs6KTt7RN8F0RcGJMgmiu/0OztJC', 'bahla', 'handmade'),
('seller', 'Yarn and Stories', 'yarn@example.com', '94567890', '$2y$10$zn1Icn3LA/b8XAmYazjr4uFpjKs6KTt7RN8F0RcGJMgmiu/0OztJC', 'muscat', 'handmade');
