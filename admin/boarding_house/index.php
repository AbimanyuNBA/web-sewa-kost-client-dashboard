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
$boardingHouses = $pdo->query($sql)->fetchAll();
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
    <th>Slug</th>
    <th>Kota</th>
    <th>Kategori</th>
    <th>Harga</th>
    <th>Alamat</th>
    <th>Deskripsi</th>
    <th>Thumbnail</th>
    <th>Aksi</th>
  </tr>
  <?php foreach($boardingHouses as $bh): ?>
    <tr>
      <td><?= $bh['id'] ?></td>
      <td><?= htmlspecialchars($bh['name']) ?></td>
      <td><?= htmlspecialchars($bh['slug']) ?></td>
      <td><?= htmlspecialchars($bh['city_name']) ?></td>
      <td><?= htmlspecialchars($bh['category_name']) ?></td>
      <td>Rp<?= number_format($bh['price'],0,',','.') ?></td>
      <td><?= nl2br(htmlspecialchars($bh['address'])) ?></td>
      <td><?= nl2br(htmlspecialchars($bh['description'])) ?></td>

      <td><?php if($bh['thumbnail']): ?><img src="/public/uploads/<?= $bh['thumbnail'] ?>" width="80"><?php endif; ?></td>
      <td>
        <a href="form.php?id=<?= $bh['id'] ?>">Edit</a> | 
        <a href="delete.php?id=<?= $bh['id'] ?>" onclick="return confirm('Hapus kost ini?')">Hapus</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</body>
</html>
