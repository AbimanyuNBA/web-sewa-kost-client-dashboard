<?php
session_start();
require_once __DIR__ . '/../../src/Auth.php';
require_once __DIR__ . '/../../src/DB.php';

if (!Auth::checkAdmin()) {
    header("Location: /web_sewa_kost/login.php");
    exit;
}

$pdo = DB::getConnection();
$sql = "SELECT bh.*, c.name as city_name, cat.name as category_name
        FROM boarding_houses bh
        JOIN cities c ON bh.city_id = c.id
        JOIN categories cat ON bh.category_id = cat.id
        ORDER BY bh.id DESC";
$houses = $pdo->query($sql)->fetchAll();
?>
<!doctype html>
<html>
<head><title>Data Kost</title></head>
<body>
<h2>Data Kost</h2>
<a href="form.php">+ Tambah Kost</a>
<table border="1" cellpadding="6">
  <tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Kota</th>
    <th>Kategori</th>
    <th>Thumbnail</th>
    <th>Harga</th>
    <th>Alamat</th>
    <th>Aksi</th>
  </tr>
  <?php foreach($houses as $h): ?>
    <tr>
      <td><?= $h['id'] ?></td>
      <td><?= htmlspecialchars($h['name']) ?></td>
      <td><?= htmlspecialchars($h['city_name']) ?></td>
      <td><?= htmlspecialchars($h['category_name']) ?></td>
      <td><?php if($h['thumbnail']): ?><img src="/public/uploads/<?= $h['thumbnail'] ?>" width="80"><?php endif; ?></td>
      <td><?= number_format($h['price']) ?></td>
      <td>
        <a href="form.php?id=<?= $h['id'] ?>">Edit</a> | 
        <a href="delete.php?id=<?= $h['id'] ?>" onclick="return confirm('Hapus kost ini?')">Hapus</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</body>
</html>
