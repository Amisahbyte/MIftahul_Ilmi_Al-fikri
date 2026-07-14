<?php
/**
 * test_koneksi.php
 * File sementara untuk mendiagnosis kenapa koneksi database gagal.
 * Taruh di folder yang sama dengan config.php, lalu buka:
 * http://localhost/nama-folder-project/test_koneksi.php
 *
 * HAPUS FILE INI setelah masalah selesai (jangan dibiarkan di server publik).
 */

echo "<h2>Diagnostik Koneksi Database</h2>";

// 1. Cek ekstensi PDO MySQL
echo "<p><strong>1. Ekstensi PDO MySQL:</strong> ";
if (extension_loaded('pdo_mysql')) {
    echo "✅ Aktif</p>";
} else {
    echo "❌ TIDAK aktif. Buka php.ini, cari baris <code>;extension=pdo_mysql</code>, hapus tanda titik-koma (;) di depannya, lalu restart Apache di XAMPP.</p>";
}

// 2. Cek daftar driver PDO yang tersedia
echo "<p><strong>2. Driver PDO tersedia:</strong> " . implode(', ', PDO::getAvailableDrivers()) . "</p>";

// 3. Coba konek langsung dengan detail error
echo "<p><strong>3. Percobaan koneksi langsung:</strong></p>";

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '8111');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ypmif_db');

try {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    echo "<p style='color:green;'>✅ BERHASIL konek ke database '" . DB_NAME . "'!</p>";

    // Cek isi tabel
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM pendaftaran");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>Jumlah data di tabel pendaftaran saat ini: " . $row['total'] . "</p>";

} catch (PDOException $e) {
    echo "<p style='color:red;'>❌ GAGAL konek. Pesan error asli:</p>";
    echo "<pre style='background:#fee2e2;padding:1rem;border-radius:6px;'>" . htmlspecialchars($e->getMessage()) . "</pre>";
}

// 4. Info versi PHP (untuk jaga-jaga)
echo "<p><strong>4. Versi PHP:</strong> " . phpversion() . "</p>";
