-- Database sistem kasir minimarket

CREATE DATABASE IF NOT EXISTS db_kasir_minimarket;
USE db_kasir_minimarket;

-- Tabel users 
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel master: produk
CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL
);

-- Tabel transaksi
CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_user INT NOT NULL,
    total INT NOT NULL DEFAULT 0,
    FOREIGN KEY (id_user) REFERENCES users(id)
);

-- Tabel detail transaksi
CREATE TABLE detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT NOT NULL,
    id_produk INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id),
    FOREIGN KEY (id_produk) REFERENCES produk(id)
);

-- Akun awal untuk login. Username: Kasir, password: kasir123
-- Kolom password berisi hash dari password_hash(), bukan password asli.
INSERT INTO users (username, password, nama_lengkap, role, created_at) VALUES
('Kasir', '$2y$10$jtZWzn48JAGeFPMko243NuRUPP8sjae0p0G1M6nktEl4x1q5K2LZC', 'Bella Briana', 'kasir', '2026-12-09 12:32:59');


-- Data produk
INSERT INTO produk (nama_produk, harga, stok) VALUES
('Air Mineral 600 ml', 3500, 100),
('Mie Instan Goreng', 4000, 80),
('Roti Tawar', 15000, 20),
('Susu UHT 250 ml', 6500, 50);
