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
$imageData = null;

// ambil list room buat dropdown
$rooms = $pdo->query("SELECT id, name FROM rooms ORDER BY name")->fetchAll();

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM room_images WHERE id = ?");
    $stmt->execute([$id]);
    $imageData = $stmt->fetch();
    if (!$imageData) {
        die("Data tidak ditemukan!");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_id = $_POST['room_id'];
    $image = $imageData['image'] ?? null;

    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../public/uploads/' . $image);
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE room_images SET room_id=?, image=? WHERE id=?");
        $stmt->execute([$room_id, $image, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO room_images (room_id, image) VALUES (?, ?)");
        $stmt->execute([$room_id, $image]);
    }

    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html>
<head><title><?= $id ? "Edit" : "Tambah" ?> Foto Kamar</title></head>
<body>
<h2><?= $id ? "Edit" : "Tambah" ?> Foto Kamar</h2>
<form method="post" enctype="multipart/form-data">
  <label>Kamar:
    <select name="room_id" required>
      <option value="">--Pilih Kamar--</option>
      <?php foreach($rooms as $r): ?>
        <option value="<?= $r['id'] ?>" <?= ($imageData && $imageData['room_id'] == $r['id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($r['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label><br>

  <label>Foto: <input type="file" name="image"></label>
  <?php if($imageData && $imageData['image']): ?>
    <img src="/public/uploads/<?= $imageData['image'] ?>" width="100">
  <?php endif; ?>
  <br>
  
  <button type="submit">Simpan</button>
</form>
</body>
</html>
