<?php
session_start(); // Menyimpan informasi pengguna di seluruh halaman(memeriksa status login)
require_once __DIR__ . '/../../src/Auth.php'; //
require_once __DIR__ . '/../../src/DB.php';

if (!Auth::checkAdmin()) {
    header("Location: /web_sewa_kost/login.php");
    exit;
}
//  Untuk memeriksa user yg akses halaman ini adalah user dengan role admin
//  dengan memanggil fungsi admin
// Jika fungsi nya mengembalikan false/bukan admin, maka akan di arahkan
// ke halaman login make header("Location") dan di execute pake exit;

$pdo = DB::getConnection(); 
$id = $_GET['id'] ?? null;
$house = null;
// Mengambil koneksi DB, objek $pdo di pake buat operasi $pdo
// $id = $_GET['id'] ?? null; Fungsi nya vuat ambil id dari url (paramter get)
// Kalo ga ada id di url, nilai nya di rubah jadi null

$cities = $pdo->query("SELECT id,name FROM cities ORDER BY name")->fetchAll();
$categories = $pdo->query("SELECT id,name FROM categories ORDER BY name")->fetchAll();

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM boarding_houses WHERE id=?");
    $stmt->execute([$id]);
    $house = $stmt->fetch();
    if (!$house) die("Data kost tidak ditemukan!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $slug = trim($_POST['slug']);
    $slug = $slug ?: strtolower(preg_replace('/[^a-z0-9]+/', '-', $name)); // auto generate slug

    $city_id = (int)$_POST['city_id'];
    $category_id = (int)$_POST['category_id'];
    $price = filter_var($_POST['price'], FILTER_VALIDATE_INT) ?: 0;
    $address = trim($_POST['address']);
    $description = trim($_POST['description']);

    // thumbnail lama
    $thumbnail = $house['thumbnail'] ?? null;

    // hapus thumbnail lama
    if (isset($_POST['delete_thumbnail']) && $thumbnail) {
        $oldPath = __DIR__ . '/../../public/uploads/' . $thumbnail;
        if (file_exists($oldPath)) unlink($oldPath);
        $thumbnail = null;
    }

    // upload file baru
    if (!empty($_FILES['thumbnail']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $thumbnail = time() . "_" . basename($_FILES['thumbnail']['name']);
            move_uploaded_file($_FILES['thumbnail']['tmp_name'], __DIR__ . '/../../public/uploads/' . $thumbnail);
        }
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE boarding_houses 
            SET name=?, slug=?, thumbnail=?, city_id=?, category_id=?, description=?, price=?, address=? 
            WHERE id=?");
        $stmt->execute([$name, $slug, $thumbnail, $city_id, $category_id, $description, $price, $address, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO boarding_houses 
            (name, slug, thumbnail, city_id, category_id, description, price, address) 
            VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([$name, $slug, $thumbnail, $city_id, $category_id, $description, $price, $address]);
    }

    header("Location: index.php?success=1");
    exit;
}
?>
<!doctype html>
<html>
<head><title><?= $id ? "Edit" : "Tambah" ?> Kost</title></head>
<body>
<h2><?= $id ? "Edit" : "Tambah" ?> Kost</h2>

<form method="post" enctype="multipart/form-data">
  <label>Nama: 
    <input type="text" name="name" value="<?= htmlspecialchars($house['name'] ?? '') ?>" required>
  </label><br>

  <label>Slug (kosongkan untuk auto): 
    <input type="text" name="slug" value="<?= htmlspecialchars($house['slug'] ?? '') ?>">
  </label><br>

  <label>Kota:
    <select name="city_id" required>
      <option value="">--Pilih Kota--</option>
      <?php foreach($cities as $c): ?>
        <option value="<?= $c['id'] ?>" <?= ($house && $house['city_id']==$c['id'])?'selected':'' ?>>
          <?= htmlspecialchars($c['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label><br>

  <label>Kategori:
    <select name="category_id" required>
      <option value="">--Pilih Kategori--</option>
      <?php foreach($categories as $cat): ?>
        <option value="<?= $cat['id'] ?>" <?= ($house && $house['category_id']==$cat['id'])?'selected':'' ?>>
          <?= htmlspecialchars($cat['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label><br>

  <label>Harga per Bulan: 
    <input type="number" name="price" value="<?= htmlspecialchars($house['price'] ?? '') ?>" required>
  </label><br>

  <label>Alamat: 
    <textarea name="address" required><?= htmlspecialchars($house['address'] ?? '') ?></textarea>
  </label><br>

  <label>Deskripsi: 
    <textarea name="description"><?= htmlspecialchars($house['description'] ?? '') ?></textarea>
  </label><br>

  <label>Thumbnail: <input type="file" name="thumbnail"></label>
  <?php if($house && $house['thumbnail']): ?>
    <br><img src="/public/uploads/<?= $house['thumbnail'] ?>" width="100"><br>
    <label><input type="checkbox" name="delete_thumbnail"> Hapus thumbnail</label>
  <?php endif; ?>
  <br><br>

  <button type="submit">Simpan</button>
</form>
</body>
</html>
