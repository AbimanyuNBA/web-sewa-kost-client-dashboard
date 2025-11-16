<?php
session_start();
require_once __DIR__ . '/../../src/Auth.php';
require_once __DIR__ . '/../../src/DB.php';

if (!Auth::checkAdmin()) {
    header("Location: /web_sewa_kost/login.php");
    exit;
}

$pdo = DB::getConnection();
$sql = "SELECT ri.*, r.name as room_name 
        FROM room_images ri
        JOIN rooms r ON ri.room_id = r.id
        ORDER BY ri.id DESC";
$images = $pdo->query($sql)->fetchAll();
?>
<!doctype html>
<html>
<head><title>Data Foto Kamar</title></head>
<body>
<h2>Data Foto Kamar</h2>
<a href="form.php">+ Tambah Foto</a>
<table border="1" cellpadding="6">
  <tr><th>ID</th><th>Kamar</th><th>Foto</th><th>Aksi</th></tr>
  <?php foreach($images as $img): ?>
    <tr>
      <td><?= $img['id'] ?></td>
      <td><?= htmlspecialchars($img['room_name']) ?></td>
      <td><?php if($img['image']): ?><img src="/public/uploads/<?= $img['image'] ?>" width="100"><?php endif; ?></td>
      <td>
        <a href="form.php?id=<?= $img['id'] ?>">Edit</a> | 
        <a href="delete.php?id=<?= $img['id'] ?>" onclick="return confirm('Hapus foto ini?')">Hapus</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</body>
</html>
