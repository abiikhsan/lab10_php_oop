<<<<<<< HEAD
-- Database Praktikum 8 + 10 (aplikasi modular)
=======
-- Database Praktikum 8 + 10 + 11 (aplikasi modular dengan autentikasi)
>>>>>>> origin/main
CREATE DATABASE IF NOT EXISTS latihan1 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE latihan1;

CREATE TABLE IF NOT EXISTS data_barang (
    id_barang  INT AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100) NOT NULL,
    kategori   VARCHAR(30)  NOT NULL,
    harga_jual INT NOT NULL DEFAULT 0,
    harga_beli INT NOT NULL DEFAULT 0,
    stok       INT NOT NULL DEFAULT 0,
    gambar     VARCHAR(255) NULL
);

<<<<<<< HEAD
-- Tabel untuk Latihan 3 (class Database) dan integrasi Form + Database
CREATE TABLE IF NOT EXISTS users (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    nama  VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
=======
-- Tabel users (Praktikum 10 + kolom autentikasi Praktikum 11)
-- Jika tabel users lama sudah berisi data, pakai sql/migrasi_praktikum11.sql
CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nama          VARCHAR(100) NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          VARCHAR(20)  NOT NULL DEFAULT 'user'
>>>>>>> origin/main
);

-- Data awal (opsional)
INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar) VALUES
('Laptop ASUS VivoBook 14', 'Komputer',   8500000, 7600000, 12, 'gambar/laptop.png'),
('Smart TV LED 32 Inch',    'Elektronik', 2750000, 2400000,  8, 'gambar/tv.png'),
('Smartphone Samsung A15',  'Hand Phone', 2650000, 2300000, 20, 'gambar/hp.png');
