-- Database Praktikum 8 + 10 + 11 (aplikasi modular dengan autentikasi)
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

-- Tabel users (Praktikum 10 + kolom autentikasi Praktikum 11)
-- Jika tabel users lama sudah berisi data, tambahkan kolom password_hash dan role (ALTER TABLE)
CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nama          VARCHAR(100) NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          VARCHAR(20)  NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS artikel (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    judul      VARCHAR(150) NOT NULL,
    isi        TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
