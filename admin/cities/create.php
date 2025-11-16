<?php
require_once __DIR__ . '/../../src/Auth.php';
session_start();
require_once __DIR__ . '/../../src/DB.php';

if (!Auth::checkAdmin()) {
    header("Location: /login.php");
    exit;
}

$pdo = DB::getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $slug = strtolower(str_replace(" ", "-", $name));

    // handle upload image
    $image = null;
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../uploads/' . $image);
    }

    $stmt = $pdo->prepare("INSERT INTO city (name, slug, image) VALUES (?, ?, ?)");
    $stmt->execute([$name, $slug, $image]);
    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html>
<head><title>Create City</title></head>
<body>
<h2>Create City</h2>
<form method="post" enctype="multipart/form-data">
  <label>Name: <input type="text" name="name" required></label><br>
  <label>Image: <input type="file" name="image"></label><br>
  <button type="submit">Save</button>
</form>
</body>
</html>
