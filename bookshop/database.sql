-- ============================================
-- BOOKSHOP DATABASE
-- Import file ini lewat phpMyAdmin (XAMPP)
-- ============================================

CREATE DATABASE IF NOT EXISTS bookshop;
USE bookshop;

-- ============================
-- TABEL USERS
-- ============================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================
-- TABEL CATEGORIES
-- ============================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

-- ============================
-- TABEL BOOKS
-- ============================
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(150) NOT NULL,
    category_id INT,
    price DECIMAL(12,2) NOT NULL,
    discount_percent INT DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    description TEXT,
    image VARCHAR(255) DEFAULT 'no-image.png',
    section ENUM('new','bestseller','trending','none') DEFAULT 'none',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ============================
-- TABEL WISHLIST
-- ============================
CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_wish (user_id, book_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- ============================
-- TABEL CART
-- ============================
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_cart (user_id, book_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- ============================
-- TABEL ORDERS (transaksi / struk)
-- ============================
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    receipt_no VARCHAR(50) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'Transfer Bank',
    status ENUM('pending','paid','shipped','completed','cancelled') DEFAULT 'paid',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================
-- TABEL ORDER ITEMS
-- ============================
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    book_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE SET NULL
);

-- ============================
-- DATA AWAL
-- ============================

-- Akun admin & user demo TIDAK dibuat di sini, supaya password
-- di-hash langsung oleh PHP (lebih aman & pasti valid).
-- Cukup buka setup.php sekali lewat browser setelah import file ini,
-- nanti otomatis dibuatkan akun:
--   Admin -> admin@bookshop.com / admin123
--   User  -> user@bookshop.com  / user123

INSERT INTO categories (name) VALUES
('Fiksi'), ('Non-Fiksi'), ('Self-Improvement'), ('Sains'), ('Komik'), ('Anak-anak');

INSERT INTO books (title, author, category_id, price, discount_percent, stock, description, image, section) VALUES
('Atomic Habits', 'James Clear', 3, 112000, 35, 50, 'Perubahan kecil yang berdampak besar untuk membangun kebiasaan baik.', 'no-image.png', 'bestseller'),
('Sapiens', 'Yuval Noah Harari', 2, 123000, 0, 30, 'Riwayat singkat umat manusia.', 'no-image.png', 'new'),
('Gadis Kretek', 'Ratih Kumala', 1, 67000, 0, 20, 'Novel tentang cinta dan sejarah kretek Indonesia.', 'no-image.png', 'new'),
('Tenang: Pikiran Jernih Sebelum Pensiun', 'Anonim', 3, 67000, 0, 15, 'Panduan hidup tenang dan terencana.', 'no-image.png', 'new'),
('Logicomix', 'Apostolos Doxiadis', 5, 85000, 0, 12, 'Novel grafis tentang pencarian kebenaran logika.', 'no-image.png', 'new'),
('Filosofi Teras', 'Henry Manampiring', 3, 65000, 0, 40, 'Filsafat Stoa untuk kehidupan modern.', 'no-image.png', 'new'),
('Sains Alam Semesta', 'Bill Bryson', 4, 47000, 0, 25, 'Perjalanan pengetahuan tentang segala sesuatu.', 'no-image.png', 'bestseller'),
('The Little Prince', 'Antoine de Saint-Exupery', 6, 47000, 0, 35, 'Kisah klasik yang menyentuh hati.', 'no-image.png', 'bestseller'),
('Psychology of Money', 'Morgan Housel', 3, 65000, 0, 45, 'Pelajaran abadi tentang kekayaan, keserakahan, dan kebahagiaan.', 'no-image.png', 'bestseller'),
('The Mountain Is You', 'Brianna Wiest', 3, 92000, 0, 22, 'Menaklukkan sabotase diri untuk menemukan diri sejati.', 'no-image.png', 'trending'),
('The Housemaid', 'Freida McFadden', 1, 90000, 0, 18, 'Thriller psikologis tentang rahasia dan pengkhianatan.', 'no-image.png', 'trending'),
('The Let Them Theory', 'Mel Robbins', 3, 115000, 0, 20, 'Cara sederhana melepaskan kendali dan hidup lebih bahagia.', 'no-image.png', 'trending'),
('Yellowface', 'R.F. Kuang', 1, 99000, 0, 16, 'Novel satir tentang dunia penerbitan.', 'no-image.png', 'trending');
