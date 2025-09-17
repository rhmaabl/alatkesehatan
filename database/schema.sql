-- Database schema untuk e-commerce alat kesehatan
CREATE DATABASE IF NOT EXISTS alatkesehatan_db;
USE alatkesehatan_db;

-- Tabel users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel categories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel products
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    category_id INT,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Tabel cart
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Tabel orders
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    payment_method VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Tabel order_items
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert sample data
INSERT INTO categories (name, description) VALUES
('Alat Medis Dasar', 'Stetoskop, tensimeter, termometer, dll'),
('Alat Bantu Jalan', 'Tongkat, walker, kursi roda'),
('Alat Terapi', 'Alat fisioterapi, pijat, dll'),
('Alat Monitoring', 'Pulse oximeter, ECG, dll'),
('Alat Kebersihan Medis', 'Hand sanitizer, masker, sarung tangan');

INSERT INTO products (name, description, price, stock, category_id) VALUES
('Stetoskop Littmann Classic III', 'Stetoskop berkualitas tinggi untuk pemeriksaan jantung dan paru-paru', 2500000, 50, 1),
('Tensimeter Digital Omron', 'Alat pengukur tekanan darah digital yang akurat', 800000, 30, 1),
('Termometer Digital', 'Termometer digital untuk mengukur suhu tubuh', 150000, 100, 1),
('Tongkat Kaki Tiga', 'Tongkat bantu jalan dengan tiga kaki untuk stabilitas', 200000, 25, 2),
('Walker Aluminium', 'Walker ringan untuk bantu jalan pasien', 500000, 15, 2),
('Kursi Roda Standar', 'Kursi roda standar untuk mobilitas pasien', 1200000, 10, 2),
('Pulse Oximeter', 'Alat pengukur saturasi oksigen dan denyut nadi', 300000, 40, 4),
('Hand Sanitizer 500ml', 'Hand sanitizer dengan kandungan alkohol 70%', 25000, 200, 5),
('Masker N95', 'Masker pelindung N95 untuk tenaga medis', 15000, 500, 5),
('Sarung Tangan Lateks', 'Sarung tangan medis sekali pakai', 5000, 1000, 5);

-- Insert admin user (password: admin123)
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@alatkesehatan.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin');
