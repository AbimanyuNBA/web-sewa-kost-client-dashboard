<?php
session_start();
require_once __DIR__ . '/../../src/Auth.php';
require_once __DIR__ . '/../../src/DB.php';

if (!Auth::checkAdmin()) {
    header("Location: /web_sewa_kost/login.php");
    exit;
}

$pdo = DB::getConnection();
$cities = $pdo->query("SELECT * FROM cities ORDER BY id DESC")->fetchAll();
?>

<!doctype html>
<html>
<head><title>Data Kota</title></head>
<body>
<h2>Data Kota</h2>
<a href="form.php">+ Tambah Kota</a>
<table border="1" cellpadding="6">
  <tr><th>ID</th><th>Nama</th><th>Slug</th><th>Image</th><th>Aksi</th></tr>
  <?php foreach($cities as $c): ?>
    <tr>
      <td><?= $c['id'] ?></td>
      <td><?= htmlspecialchars($c['name']) ?></td>
      <td><?= htmlspecialchars($c['slug']) ?></td>
      <td><?php if($c['image']): ?><img src="/public/uploads/<?= $c['image'] ?>" width="80"><?php endif; ?></td>
      <td>
        <a href="form.php?id=<?= $c['id'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $c['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</body>
</html>
