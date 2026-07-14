-- ============================================
-- database.sql
-- Struktur database untuk Yayasan Miftahul Ilmi Al-fikri
-- Cara pakai: buka phpMyAdmin -> Import -> pilih file ini
-- atau jalankan lewat tab SQL di phpMyAdmin
-- ============================================

CREATE DATABASE IF NOT EXISTS ypmif_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE ypmif_db;

CREATE TABLE IF NOT EXISTS pendaftaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    usia INT NOT NULL,
    whatsapp VARCHAR(20) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    kelompok ENUM('Anak-anak', 'Remaja', 'Dewasa') NOT NULL,
    program VARCHAR(100) NOT NULL,
    pesan TEXT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
