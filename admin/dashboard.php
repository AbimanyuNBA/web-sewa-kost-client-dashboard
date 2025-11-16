<?php
require_once __DIR__ . '/../src/Auth.php';
if (!Auth::checkAdmin()) { header('Location: login.php'); exit; }
?>
<!doctype html>
<html>
<head><title>Dashboard</title></head>
<body>
<h1>Dashboard Admin</h1>
<p>Selamat datang, <?= htmlspecialchars(Auth::user()['name']) ?>!</p>
<ul>
  <li><a href="cities/list.php">Kelola Kota</a></li>
  <li><a href="categories/index.php">Kelola Kategori</a></li>
  <li><a href="boarding_house/index.php">Kelola Kos</a></li>
  <li><a href="rooms/index.php">Kelola Kamar</a></li>
  <li><a href="bonuses/index.php">Kelola Bonus</a></li>
</ul>
<a href="logout.php">Logout</a>
</body>
</html>
