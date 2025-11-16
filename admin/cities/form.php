<?php
require_once __DIR__ . '/../../src/DB.php';
require_once __DIR__ . '/../../src/Auth.php';
if(!Auth::checkAdmin()) { header('Location: ../login.php'); exit; }

$pdo = DB::getConnection();
$id = $_GET['id'] ?? null;
$city = null;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM cities WHERE id=?");
    $stmt->execute([$id]);
    $city = $stmt->fetch();
}
?>
<!doctype html>
<html>
<head><title><?= $id ? "Edit Kota" : "Tambah Kota" ?></title></head>
<body>
<h2><?= $id ? "Edit Kota" : "Tambah Kota" ?></h2>
<form action="save.php" method="post" enctype="multipart/form-data">
  <input type="hidden" name="id" value="<?= $city['id'] ?? '' ?>">
  <label>Nama Kota: <input type="text" name="name" value="<?= htmlspecialchars($city['name'] ?? '') ?>" required></label><br>
  <label>Slug: <input type="text" name="slug" value="<?= htmlspecialchars($city['slug'] ?? '') ?>" required></label><br>
  <label>Image: <input type="file" name="image"></label>
  <?php if(!empty($city['image'])): ?>
    <img src="/public/uploads/<?= $city['image'] ?>" width="80">
  <?php endif; ?><br>
  <button type="submit">Simpan</button>
</form>
</body>
</html>
