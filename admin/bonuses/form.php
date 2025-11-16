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
$bonus = null;

// ambil list kost
$houses = $pdo->query("SELECT id, name FROM boarding_houses ORDER BY name")->fetchAll();

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM bonus WHERE id = ?");
    $stmt->execute([$id]);
    $bonus = $stmt->fetch();
    if (!$bonus) die("Data bonus tidak ditemukan!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $boarding_house_id = $_POST['boarding_house_id'];
    $name = trim($_POST['name']);
    $description = $_POST['description'];

    // upload image
    $image = $bonus['image'] ?? null;
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../public/uploads/' . $image);
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE bonus 
            SET boarding_house_id=?, image=?, name=?, description=? 
            WHERE id=?");
        $stmt->execute([$boarding_house_id, $image, $name, $description, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO bonus 
            (boarding_house_id, image, name, description) 
            VALUES (?, ?, ?, ?)");
        $stmt->execute([$boarding_house_id, $image, $name, $description]);
    }

    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html>
<head><title><?= $id ? "Edit" : "Tambah" ?> Bonus</title></head>
<body>
<h2><?= $id ? "Edit" : "Tambah" ?> Bonus</h2>
<form method="post" enctype="multipart/form-data">
  <label>Kost:
    <select name="boarding_house_id" required>
      <option value="">-- Pilih Kost --</option>
      <?php foreach($houses as $h): ?>
        <option value="<?= $h['id'] ?>" <?= ($bonus && $bonus['boarding_house_id'] == $h['id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($h['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label><br>

  <label>Nama: <input type="text" name="name" value="<?= htmlspecialchars($bonus['name'] ?? '') ?>" required></label><br>
  <label>Deskripsi:<br>
    <textarea name="description" rows="4" cols="40"><?= htmlspecialchars($bonus['description'] ?? '') ?></textarea>
  </label><br>

  <label>Image: <input type="file" name="image"></label>
  <?php if($bonus && $bonus['image']): ?>
    <img src="/public/uploads/<?= $bonus['image'] ?>" width="80">
  <?php endif; ?>
  <br>

  <button type="submit">Simpan</button>
</form>
</body>
</html>
