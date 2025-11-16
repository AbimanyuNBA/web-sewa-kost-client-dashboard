<?php
session_start();
require_once __DIR__ . '/../../src/Auth.php';
require_once __DIR__ . '/../../src/DB.php';

if (!Auth::checkAdmin()) {
    header("Location: /web_sewa_kost/login.php");
    exit;
}

$pdo = DB::getConnection();
$id = $_GET['id'] ?? null;
$house = null;

// ambil list kota & kategori
$cities = $pdo->query("SELECT id, name FROM cities ORDER BY name")->fetchAll();
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM boarding_houses WHERE id = ?");
    $stmt->execute([$id]);
    $house = $stmt->fetch();
    if (!$house) die("Data kost tidak ditemukan!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $slug = trim($_POST['slug']);
    $city_id = $_POST['city_id'];
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // upload thumbnail
    $thumbnail = $house['thumbnail'] ?? null;
    if (!empty($_FILES['thumbnail']['name'])) {
        $thumbnail = time() . "_" . basename($_FILES['thumbnail']['name']);
        move_uploaded_file($_FILES['thumbnail']['tmp_name'], __DIR__ . '/../../public/uploads/' . $thumbnail);
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE boarding_houses 
            SET name=?, slug=?, thumbnail=?, city_id=?, category_id=?, description=?, price=?
            WHERE id=?");
        $stmt->execute([$name, $slug, $thumbnail, $city_id, $category_id, $description, $price, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO boarding_houses 
            (name, slug, thumbnail, city_id, category_id, description, price) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $slug, $thumbnail, $city_id, $category_id, $description, $price]);
    }

    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html>
<head><title><?= $id ? "Edit" : "Tambah" ?> Kost</title></head>
<body>
<h2><?= $id ? "Edit" : "Tambah" ?> Kost</h2>
<form method="post" enctype="multipart/form-data">
  <label>Nama: <input type="text" name="name" value="<?= htmlspecialchars($house['name'] ?? '') ?>" required></label><br>
  <label>Slug: <input type="text" name="slug" value="<?= htmlspecialchars($house['slug'] ?? '') ?>" required></label><br>
  
  <label>Kota:
    <select name="city_id" required>
      <option value="">-- Pilih Kota --</option>
      <?php foreach($cities as $c): ?>
        <option value="<?= $c['id'] ?>" <?= ($house && $house['city_id'] == $c['id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($c['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label><br>

  <label>Kategori:
    <select name="category_id" required>
      <option value="">-- Pilih Kategori --</option>
      <?php foreach($categories as $cat): ?>
        <option value="<?= $cat['id'] ?>" <?= ($house && $house['category_id'] == $cat['id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($cat['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label><br>

  <label>Thumbnail: <input type="file" name="thumbnail"></label>
  <?php if($house && $house['thumbnail']): ?>
    <img src="/public/uploads/<?= $house['thumbnail'] ?>" width="80">
  <?php endif; ?>
  <br>

  <label>Deskripsi:<br>
    <textarea name="description" rows="5" cols="40"><?= htmlspecialchars($house['description'] ?? '') ?></textarea>
  </label><br>

  <label>Harga: <input type="number" name="price" value="<?= htmlspecialchars($house['price'] ?? '') ?>" required></label><br>
  
  <button type="submit">Simpan</button>
</form>
</body>
</html>
