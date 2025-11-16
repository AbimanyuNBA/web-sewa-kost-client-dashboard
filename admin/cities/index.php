<?php
require_once __DIR__ . '/../../src/DB.php';
session_start();
require_once __DIR__ . '/../../src/Auth.php';

if (!Auth::checkAdmin()) {
    header("Location: /login.php");
    exit;
}

$pdo = DB::getConnection();
$cities = $pdo->query("SELECT * FROM cities ORDER BY id DESC")->fetchAll();
?>
<!doctype html>
<html>
<head><title>City Management</title></head>
<body>
<h2>City List</h2>
<a href="create.php">+ Add New City</a>
<table border="1" cellpadding="8">
  <tr><th>ID</th><th>Name</th><th>Slug</th><th>Image</th><th>Action</th></tr>
  <?php foreach($cities as $c): ?>
  <tr>
    <td><?= $c['id'] ?></td>
    <td><?= htmlspecialchars($c['name']) ?></td>
    <td><?= htmlspecialchars($c['slug']) ?></td>
    <td><img src="/uploads/<?= $c['image'] ?>" width="60"></td>
    <td>
      <a href="edit.php?id=<?= $c['id'] ?>">Edit</a> | 
      <a href="delete.php?id=<?= $c['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</body>
</html>
