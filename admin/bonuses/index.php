<?php
session_start();
require_once __DIR__ . '/../../src/Auth.php';
require_once __DIR__ . '/../../src/DB.php';

if (!Auth::checkAdmin()) {
    header("Location: /web_sewa_kost/login.php");
    exit;
}

$pdo = DB::getConnection();
$sql = "SELECT b.*, bh.name as boarding_name 
        FROM bonus b
        JOIN boarding_houses bh ON b.boarding_house_id = bh.id
        ORDER BY b.id DESC";
$bonus = $pdo->query($sql)->fetchAll();
?>
<!doctype html>
<html>
<head><title>Data Bonus Kost</title></head>
<body>
<h2>Data Bonus Kost</h2>
<a href="form.php">+ Tambah Bonus</a>
<table border="1" cellpadding="6">
  <tr>
    <th>ID</th>
    <th>Kost</th>
    <th>Nama</th>
    <th>Deskripsi</th>
    <th>Image</th>
    <th>Aksi</th>
  </tr>
  <?php foreach($bonus as $b): ?>
    <tr>
      <td><?= $b['id'] ?></td>
      <td><?= htmlspecialchars($b['boarding_name']) ?></td>
      <td><?= htmlspecialchars($b['name']) ?></td>
      <td><?= htmlspecialchars($b['description']) ?></td>
      <td><?php if($b['image']): ?><img src="/public/uploads/<?= $b['image'] ?>" width="80"><?php endif; ?></td>
      <td>
        <a href="form.php?id=<?= $b['id'] ?>">Edit</a> | 
        <a href="delete.php?id=<?= $b['id'] ?>" onclick="return confirm('Hapus bonus ini?')">Hapus</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</body>
</html>
