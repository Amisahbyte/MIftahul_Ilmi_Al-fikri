<?php
/**
 * admin.php
 * Halaman sederhana untuk melihat daftar pendaftar yang masuk.
 * Akses lewat: http://localhost/nama-folder-project/admin.php
 * (Untuk penggunaan nyata/publik, halaman ini sebaiknya diberi login/password!)
 */

require_once 'config.php';

$pdo = getConnection();
$data = [];
$errorMsg = '';

if ($pdo === null) {
    $errorMsg = 'Tidak dapat terhubung ke database.';
} else {
    try {
        $stmt = $pdo->query('SELECT * FROM pendaftaran ORDER BY created_at DESC');
        $data = $stmt->fetchAll();
    } catch (PDOException $e) {
        $errorMsg = 'Gagal mengambil data: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pendaftaran — Yayasan Miftahul Ilmi Al-fikri</title>
<style>
  body { font-family: Arial, sans-serif; background:#f4f6f5; margin:0; padding:2rem; }
  h1 { color:#0A332A; }
  table { width:100%; border-collapse: collapse; background:#fff; box-shadow:0 1px 4px rgba(0,0,0,.1); }
  th, td { padding: 10px 12px; border-bottom: 1px solid #eee; text-align:left; font-size:14px; }
  th { background:#0A332A; color:#fff; }
  tr:hover { background:#f9f9f9; }
  .empty { padding:2rem; text-align:center; color:#888; }
  .error { color:#b91c1c; background:#fee2e2; padding:1rem; border-radius:6px; }
  .count { color:#555; margin-bottom:1rem; }
</style>
</head>
<body>
  <h1>Data Pendaftaran Santri</h1>

  <?php if ($errorMsg): ?>
    <p class="error"><?= htmlspecialchars($errorMsg) ?></p>
  <?php elseif (empty($data)): ?>
    <p class="empty">Belum ada data pendaftaran yang masuk.</p>
  <?php else: ?>
    <p class="count">Total pendaftar: <strong><?= count($data) ?></strong></p>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Usia</th>
          <th>WhatsApp</th>
          <th>Email</th>
          <th>Kelompok</th>
          <th>Program</th>
          <th>Pesan</th>
          <th>Waktu Daftar</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($data as $i => $row): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= htmlspecialchars($row['nama']) ?></td>
          <td><?= htmlspecialchars($row['usia']) ?></td>
          <td><?= htmlspecialchars($row['whatsapp']) ?></td>
          <td><?= htmlspecialchars($row['email'] ?? '-') ?></td>
          <td><?= htmlspecialchars($row['kelompok']) ?></td>
          <td><?= htmlspecialchars($row['program']) ?></td>
          <td><?= htmlspecialchars($row['pesan'] ?? '-') ?></td>
          <td><?= htmlspecialchars($row['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</body>
</html>
