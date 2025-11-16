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
$room = null;

// ambil list kost untuk dropdown
$boardingHouses = $pdo->query("SELECT id, name FROM boarding_houses ORDER BY name")->fetchAll();

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
    $stmt->execute([$id]);
    $room = $stmt->fetch();
    if (!$room) {
        die("Kamar tidak ditemukan!");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $boarding_house_id = $_POST['boarding_house_id'];
    $name = trim($_POST['name']);
    $room_type = trim($_POST['room_type']);
    $square_feet = (int) $_POST['square_feet'];
    $price_per_month = (int) $_POST['price_per_month'];
    $is_available = isset($_POST['is_available']) ? 1 : 0;

    if ($id) {
        $stmt = $pdo->prepare("UPDATE rooms 
            SET boarding_house_id=?, name=?, room_type=?, square_feet=?, price_per_month=?, is_available=? 
            WHERE id=?");
        $stmt->execute([$boarding_house_id, $name, $room_type, $square_feet, $price_per_month, $is_available, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO rooms 
            (boarding_house_id, name, room_type, square_feet, price_per_month, is_available) 
            VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$boarding_house_id, $name, $room_type, $square_feet, $price_per_month, $is_available]);
    }

    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html>
<head><title><?= $id ? "Edit" : "Tambah" ?> Kamar</title></head>
<body>
<h2><?= $id ? "Edit" : "Tambah" ?> Kamar</h2>
<form method="post">
  <label>Kost:
    <select name="boarding_house_id" required>
      <option value="">--Pilih Kost--</option>
      <?php foreach($boardingHouses as $bh): ?>
        <option value="<?= $bh['id'] ?>" <?= ($room && $room['boarding_house_id'] == $bh['id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($bh['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label><br><br>

  <label>Nama Kamar: 
    <input type="text" name="name" value="<?= htmlspecialchars($room['name'] ?? '') ?>" required>
  </label><br><br>

  <label>Tipe Kamar: 
    <input type="text" name="room_type" value="<?= htmlspecialchars($room['room_type'] ?? '') ?>" required>
  </label><br><br>

  <label>Luas (m²): 
    <input type="number" name="square_feet" value="<?= htmlspecialchars($room['square_feet'] ?? '') ?>" required>
  </label><br><br>

  <label>Harga per Bulan: 
    <input type="number" name="price_per_month" value="<?= htmlspecialchars($room['price_per_month'] ?? '') ?>" required>
  </label><br><br>

  <label>Status: 
    <input type="checkbox" name="is_available" <?= ($room && $room['is_available']) ? 'checked' : '' ?>> Tersedia
  </label><br><br>
  
  <button type="submit">Simpan</button>
</form>
</body>
</html>
