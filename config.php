<?php
/**
 * config.php
 * Konfigurasi koneksi database untuk Yayasan Miftahul Ilmi Al-fikri
 * Sesuaikan HOST, USER, PASS, DB_NAME dengan pengaturan localhost Anda
 * (default XAMPP: host=localhost, user=root, password kosong)
 */

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '8111');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ypmif_db');

// Membuat koneksi menggunakan PDO (lebih aman dari SQL Injection)
function getConnection() {
    try {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // Jangan tampilkan detail error database ke publik, cukup log
        error_log('Koneksi database gagal: ' . $e->getMessage());
        return null;
    }
}
