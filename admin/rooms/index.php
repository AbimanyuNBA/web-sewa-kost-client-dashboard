<?php
session_start();
require_once __DIR__ . '/../../src/Auth.php';
require_once __DIR__ . '/../../src/DB.php';

if (!Auth::checkAdmin()) {
    header("Location: /web_sewa_kost/login.php");
    exit;
}

$pdo = DB::getConnection();
$sql = "SELECT r.*, bh.name as boarding_name 
        FROM rooms r 
        JOIN boarding_houses bh ON r.boarding_house_id = bh.id
        ORDER BY r.id DESC";
$rooms = $pdo->query($sql)->fetchAll();
?>
<!doctype html>
<html>
<head><title>Data Kamar</title></head>
<body>
<h2>Data Kamar</h2>
<a href="form.php">+ Tambah Kamar</a>
<table border="1" cellpadding="6">
  <tr>
    <th>ID</th><th>Kost</th><th>Nama</th><th>Tipe</th>
    <th>Luas</th><th>Harga/Bulan</th><th>Status</th><th>Aksi</th>
  </tr>
  <?php foreach($rooms as $r): ?>
    <tr>
      <td><?= $r['id'] ?></td>
      <td><?= htmlspecialchars($r['boarding_name']) ?></td>
      <td><?= htmlspecialchars($r['name']) ?></td>
      <td><?= htmlspecialchars($r['room_type']) ?></td>
      <td><?= htmlspecialchars($r['square_feet']) ?> m²</td>
      <td>Rp <?= number_format($r['price_per_month'], 0, ',', '.') ?></td>
      <td><?= $r['is_available'] ? 'Tersedia' : 'Tidak' ?></td>
      <td>
        <a href="form.php?id=<?= $r['id'] ?>">Edit</a> | 
        <a href="delete.php?id=<?= $r['id'] ?>" onclick="return confirm('Hapus kamar ini?')">Hapus</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</body>
</html>
