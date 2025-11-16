<?php
require_once __DIR__ . '/../../src/DB.php';
require_once __DIR__ . '/../../src/Auth.php';
if(!Auth::checkAdmin()) { header('Location: ../login.php'); exit; }

$pdo = DB::getConnection();
$id = $_POST['id'] ?? null;
$name = trim($_POST['name']);
$slug = trim($_POST['slug']);
$imageName = null;

if (!empty($_FILES['image']['name'])) {
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $imageName = uniqid() . "." . strtolower($ext);
    move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . "/../../public/uploads/" . $imageName);
}

if ($id) {
    // update
    if ($imageName) {
        $stmt = $pdo->prepare("UPDATE cities SET name=?, slug=?, image=? WHERE id=?");
        $stmt->execute([$name, $slug, $imageName, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE cities SET name=?, slug=? WHERE id=?");
        $stmt->execute([$name, $slug, $id]);
    }
} else {
    // insert
    $stmt = $pdo->prepare("INSERT INTO cities (name, slug, image) VALUES (?,?,?)");
    $stmt->execute([$name, $slug, $imageName]);
}
header("Location: list.php");
exit;
