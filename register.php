<?php
/**
 * register.php
 * Menerima data dari form pendaftaran (js/main.js -> fetch('register.php'))
 * lalu memvalidasi dan menyimpannya ke database MySQL.
 * Mengembalikan response JSON: { success: bool, message: string }
 */

header('Content-Type: application/json; charset=utf-8');

require_once 'config.php';

// Hanya izinkan method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan.']);
    exit;
}

// Ambil & bersihkan input
$nama     = trim($_POST['nama'] ?? '');
$usia     = trim($_POST['usia'] ?? '');
$whatsapp = trim($_POST['whatsapp'] ?? '');
$email    = trim($_POST['email'] ?? '');
$kelompok = trim($_POST['kelompok'] ?? '');
$program  = trim($_POST['program'] ?? '');
$pesan    = trim($_POST['pesan'] ?? '');

// ---------- Validasi server-side (cadangan dari validasi JS di main.js) ----------
$errors = [];

if (mb_strlen($nama) < 3) {
    $errors[] = 'Nama wajib diisi minimal 3 huruf.';
}

if (!ctype_digit((string)$usia) || (int)$usia < 4 || (int)$usia > 100) {
    $errors[] = 'Usia harus berupa angka antara 4 - 100 tahun.';
}

if (!preg_match('/^[0-9+\s-]{9,15}$/', $whatsapp)) {
    $errors[] = 'Nomor WhatsApp tidak valid.';
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Format email tidak valid.';
}

if (!in_array($kelompok, ['Anak-anak', 'Remaja', 'Dewasa'], true)) {
    $errors[] = 'Kelompok usia harus dipilih.';
}

if ($program === '') {
    $errors[] = 'Program yang diminati harus dipilih.';
}

if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'message' => implode(' ', $errors)
    ]);
    exit;
}

// ---------- Simpan ke database ----------
$pdo = getConnection();

if ($pdo === null) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Tidak dapat terhubung ke database. Periksa pengaturan config.php dan pastikan MySQL sedang berjalan.'
    ]);
    exit;
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO pendaftaran (nama, usia, whatsapp, email, kelompok, program, pesan)
         VALUES (:nama, :usia, :whatsapp, :email, :kelompok, :program, :pesan)'
    );

    $stmt->execute([
        ':nama'     => $nama,
        ':usia'     => (int)$usia,
        ':whatsapp' => $whatsapp,
        ':email'    => $email !== '' ? $email : null,
        ':kelompok' => $kelompok,
        ':program'  => $program,
        ':pesan'    => $pesan !== '' ? $pesan : null,
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Pendaftaran berhasil! Tim kami akan menghubungi Anda via WhatsApp dalam 1-2 hari kerja.'
    ]);

} catch (PDOException $e) {
    error_log('Gagal menyimpan pendaftaran: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.'
    ]);
}
